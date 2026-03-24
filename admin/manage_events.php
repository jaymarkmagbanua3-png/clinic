<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php"); exit;
}

$message = $error = '';

// Handle Add Event
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_event'])) {
    $title       = htmlspecialchars(trim($_POST['title']));
    $description = htmlspecialchars(trim($_POST['description']));
    $event_date  = $_POST['event_date'];
    $end_date    = $_POST['end_date'] ?: $_POST['event_date'];
    $event_time  = $_POST['event_time'] ?: null;
    $location    = htmlspecialchars(trim($_POST['location']));
    $event_type  = $_POST['event_type'];
    $audience    = $_POST['target_audience'];
    $is_holiday  = isset($_POST['is_holiday']) ? 1 : 0;
    $created_by  = $_SESSION['user_id'];

    if (empty($title) || empty($event_date)) {
        $error = "❌ Title and Event Date are required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO school_events (title, description, event_date, end_date, event_time, location, event_type, target_audience, is_holiday, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssssii", $title, $description, $event_date, $end_date, $event_time, $location, $event_type, $audience, $is_holiday, $created_by);
        if ($stmt->execute()) {
            $message = "✅ Event added successfully!";
            // Auto-notify all users
            $notif_msg = "📅 New Event: $title on " . date('F d, Y', strtotime($event_date)) . ($location ? " at $location" : "");
            $users_q = $conn->query("SELECT id FROM users");
            while ($u = $users_q->fetch_assoc()) {
                $ns = $conn->prepare("INSERT INTO notifications (recipient_id, sender_id, title, message, notification_type) VALUES (?, ?, ?, ?, 'General')");
                $ns->bind_param("iiss", $u['id'], $created_by, $title, $notif_msg);
                $ns->execute(); $ns->close();
            }
        } else { $error = "❌ " . $conn->error; }
        $stmt->close();
    }
}

// Handle Delete
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_event'])) {
    $id = intval($_POST['event_id']);
    $conn->query("DELETE FROM school_events WHERE id = $id");
    $message = "✅ Event deleted.";
}

// Handle Edit
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_event'])) {
    $id          = intval($_POST['event_id']);
    $title       = htmlspecialchars(trim($_POST['title']));
    $description = htmlspecialchars(trim($_POST['description']));
    $event_date  = $_POST['event_date'];
    $end_date    = $_POST['end_date'] ?: $_POST['event_date'];
    $event_time  = $_POST['event_time'] ?: null;
    $location    = htmlspecialchars(trim($_POST['location']));
    $event_type  = $_POST['event_type'];
    $audience    = $_POST['target_audience'];
    $is_holiday  = isset($_POST['is_holiday']) ? 1 : 0;

    $stmt = $conn->prepare("UPDATE school_events SET title=?, description=?, event_date=?, end_date=?, event_time=?, location=?, event_type=?, target_audience=?, is_holiday=? WHERE id=?");
    $stmt->bind_param("ssssssssii", $title, $description, $event_date, $end_date, $event_time, $location, $event_type, $audience, $is_holiday, $id);
    if ($stmt->execute()) $message = "✅ Event updated!";
    else $error = "❌ " . $conn->error;
    $stmt->close();
}

// Get events grouped by upcoming / past
$upcoming = $conn->query("SELECT * FROM school_events WHERE event_date >= CURDATE() ORDER BY event_date ASC");
$past     = $conn->query("SELECT * FROM school_events WHERE event_date < CURDATE()  ORDER BY event_date DESC LIMIT 20");

$type_colors = [
    'Holiday'=>'danger','Exam'=>'warning','Meeting'=>'info','Seminar'=>'secondary',
    'Sports'=>'success','Cultural'=>'primary','Announcement'=>'dark','Other'=>'light'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage School Events</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
body { background:#f0f4f8; }
.navbar-events { background: linear-gradient(135deg,#f093fb 0%,#f5576c 100%); }
.card { border:none; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,.08); }
.card-header { border-radius:12px 12px 0 0!important; border:none; }
.event-type-pill { font-size:11px; padding:3px 10px; border-radius:20px; font-weight:600; }
.form-section { background:white; border-radius:12px; padding:28px; box-shadow:0 4px 20px rgba(0,0,0,.08); }
.table td,th { vertical-align:middle; }
.icon-flag { color:#f5576c; }
.timeline-dot { width:12px;height:12px;border-radius:50%;display:inline-block;margin-right:8px; }
</style>
</head>
<body>
<nav class="navbar-events navbar navbar-expand-lg navbar-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php"><i class="fas fa-calendar-alt"></i> Campus Bridge – Events</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
            <a class="nav-link" href="../events.php"><i class="fas fa-eye"></i> View Calendar</a>
            <a class="nav-link" href="../do_logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
</nav>

<div class="container pb-5">
<h2 class="mb-1"><i class="fas fa-calendar-plus text-danger"></i> School Events Management</h2>
<p class="text-muted mb-4">Create, edit and delete school events. Events are visible to all relevant users.</p>

<?php if ($message): ?><div class="alert alert-success alert-dismissible fade show"><?= htmlspecialchars($message) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
<?php if ($error):   ?><div class="alert alert-danger  alert-dismissible fade show"><?= htmlspecialchars($error)   ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

<div class="row g-4">
<!-- Add Form -->
<div class="col-lg-4">
<div class="form-section">
    <h5 class="mb-3"><i class="fas fa-plus-circle text-danger"></i> Add New Event</h5>
    <form method="POST">
        <div class="mb-2"><label class="form-label fw-semibold">Title *</label>
        <input type="text" name="title" class="form-control" required placeholder="e.g. Science Fair 2026"></div>
        <div class="mb-2"><label class="form-label fw-semibold">Description</label>
        <textarea name="description" class="form-control" rows="2" placeholder="Details about the event..."></textarea></div>
        <div class="row mb-2">
            <div class="col"><label class="form-label fw-semibold">Start Date *</label>
            <input type="date" name="event_date" class="form-control" required value="<?= date('Y-m-d') ?>"></div>
            <div class="col"><label class="form-label fw-semibold">End Date</label>
            <input type="date" name="end_date" class="form-control"></div>
        </div>
        <div class="mb-2"><label class="form-label fw-semibold">Time</label>
        <input type="time" name="event_time" class="form-control"></div>
        <div class="mb-2"><label class="form-label fw-semibold">Location</label>
        <input type="text" name="location" class="form-control" placeholder="e.g. School Gymnasium"></div>
        <div class="mb-2"><label class="form-label fw-semibold">Event Type</label>
        <select name="event_type" class="form-select">
            <option value="Announcement">📢 Announcement</option>
            <option value="Exam">📝 Exam</option>
            <option value="Meeting">🤝 Meeting</option>
            <option value="Seminar">🎓 Seminar</option>
            <option value="Sports">⚽ Sports</option>
            <option value="Cultural">🎭 Cultural</option>
            <option value="Holiday">🎉 Holiday</option>
            <option value="Other">📌 Other</option>
        </select></div>
        <div class="mb-2"><label class="form-label fw-semibold">Audience</label>
        <select name="target_audience" class="form-select">
            <option value="All">👥 All</option>
            <option value="Students">🎓 Students</option>
            <option value="Teachers">👨‍🏫 Teachers</option>
            <option value="Parents">👨‍👧 Parents</option>
        </select></div>
        <div class="mb-3 form-check">
            <input type="checkbox" name="is_holiday" class="form-check-input" id="isHoliday">
            <label class="form-check-label" for="isHoliday">🚩 Mark as No-Class Day</label>
        </div>
        <button type="submit" name="add_event" class="btn btn-danger w-100 fw-bold">
            <i class="fas fa-calendar-plus"></i> Add Event
        </button>
    </form>
</div>
</div>

<!-- Events Table -->
<div class="col-lg-8">
    <!-- Upcoming -->
    <div class="card mb-4">
        <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-calendar-check"></i> Upcoming Events</h5>
            <span class="badge bg-white text-danger"><?= $upcoming->num_rows ?></span>
        </div>
        <div class="card-body p-0">
        <?php if ($upcoming->num_rows > 0): ?>
        <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>Event</th><th>Date</th><th>Type</th><th>Audience</th><th>Actions</th></tr></thead>
            <tbody>
            <?php while ($ev = $upcoming->fetch_assoc()): 
                $color = $type_colors[$ev['event_type']] ?? 'secondary'; ?>
            <tr>
                <td>
                    <?php if ($ev['is_holiday']): ?><i class="fas fa-flag text-danger me-1" title="No-class day"></i><?php endif; ?>
                    <strong><?= htmlspecialchars($ev['title']) ?></strong>
                    <?php if ($ev['location']): ?><br><small class="text-muted"><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($ev['location']) ?></small><?php endif; ?>
                </td>
                <td><small><?= date('M d', strtotime($ev['event_date'])) ?><?= ($ev['end_date'] && $ev['end_date'] !== $ev['event_date']) ? '–'.date('d', strtotime($ev['end_date'])) : '' ?></small></td>
                <td><span class="badge bg-<?= $color ?> event-type-pill"><?= $ev['event_type'] ?></span></td>
                <td><small><?= $ev['target_audience'] ?></small></td>
                <td>
                    <button class="btn btn-sm btn-outline-primary me-1" onclick="editEvent(<?= htmlspecialchars(json_encode($ev)) ?>)" title="Edit"><i class="fas fa-edit"></i></button>
                    <form method="POST" class="d-inline" onsubmit="return confirm('Delete this event?')">
                        <input type="hidden" name="event_id" value="<?= $ev['id'] ?>">
                        <button type="submit" name="delete_event" class="btn btn-sm btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        </div>
        <?php else: ?>
        <div class="text-center py-4 text-muted"><i class="fas fa-calendar" style="font-size:40px"></i><p class="mt-2">No upcoming events. Add one!</p></div>
        <?php endif; ?>
        </div>
    </div>

    <!-- Past Events -->
    <div class="card">
        <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-history"></i> Past Events</h5>
            <span class="badge bg-white text-secondary"><?= $past->num_rows ?></span>
        </div>
        <div class="card-body p-0">
        <?php if ($past->num_rows > 0): ?>
        <div class="table-responsive">
        <table class="table table-hover mb-0 table-sm">
            <thead class="table-light"><tr><th>Event</th><th>Date</th><th>Type</th><th>Action</th></tr></thead>
            <tbody>
            <?php while ($ev = $past->fetch_assoc()):
                $color = $type_colors[$ev['event_type']] ?? 'secondary'; ?>
            <tr class="text-muted">
                <td><?= htmlspecialchars($ev['title']) ?></td>
                <td><small><?= date('M d, Y', strtotime($ev['event_date'])) ?></small></td>
                <td><span class="badge bg-<?= $color ?> event-type-pill"><?= $ev['event_type'] ?></span></td>
                <td>
                    <form method="POST" class="d-inline" onsubmit="return confirm('Delete this event?')">
                        <input type="hidden" name="event_id" value="<?= $ev['id'] ?>">
                        <button type="submit" name="delete_event" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        </div>
        <?php else: ?><p class="text-center text-muted p-3">No past events found.</p><?php endif; ?>
        </div>
    </div>
</div><!-- col -->
</div><!-- row -->
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
<div class="modal-dialog modal-lg">
<div class="modal-content">
<div class="modal-header bg-primary text-white">
    <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Event</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>
<form method="POST">
<div class="modal-body row g-3">
    <input type="hidden" name="event_id" id="edit_id">
    <div class="col-12"><label class="form-label fw-semibold">Title *</label>
    <input type="text" name="title" id="edit_title" class="form-control" required></div>
    <div class="col-12"><label class="form-label fw-semibold">Description</label>
    <textarea name="description" id="edit_description" class="form-control" rows="2"></textarea></div>
    <div class="col-md-6"><label class="form-label fw-semibold">Start Date *</label>
    <input type="date" name="event_date" id="edit_date" class="form-control" required></div>
    <div class="col-md-6"><label class="form-label fw-semibold">End Date</label>
    <input type="date" name="end_date" id="edit_end_date" class="form-control"></div>
    <div class="col-md-6"><label class="form-label fw-semibold">Time</label>
    <input type="time" name="event_time" id="edit_time" class="form-control"></div>
    <div class="col-md-6"><label class="form-label fw-semibold">Location</label>
    <input type="text" name="location" id="edit_location" class="form-control"></div>
    <div class="col-md-6"><label class="form-label fw-semibold">Event Type</label>
    <select name="event_type" id="edit_type" class="form-select">
        <option value="Announcement">📢 Announcement</option>
        <option value="Exam">📝 Exam</option>
        <option value="Meeting">🤝 Meeting</option>
        <option value="Seminar">🎓 Seminar</option>
        <option value="Sports">⚽ Sports</option>
        <option value="Cultural">🎭 Cultural</option>
        <option value="Holiday">🎉 Holiday</option>
        <option value="Other">📌 Other</option>
    </select></div>
    <div class="col-md-6"><label class="form-label fw-semibold">Audience</label>
    <select name="target_audience" id="edit_audience" class="form-select">
        <option value="All">👥 All</option>
        <option value="Students">🎓 Students</option>
        <option value="Teachers">👨‍🏫 Teachers</option>
        <option value="Parents">👨‍👧 Parents</option>
    </select></div>
    <div class="col-12 form-check ms-2">
        <input type="checkbox" name="is_holiday" class="form-check-input" id="edit_holiday">
        <label class="form-check-label" for="edit_holiday">🚩 No-Class Day</label>
    </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
    <button type="submit" name="edit_event" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>
</div>
</form>
</div></div></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function editEvent(ev) {
    document.getElementById('edit_id').value         = ev.id;
    document.getElementById('edit_title').value      = ev.title;
    document.getElementById('edit_description').value= ev.description || '';
    document.getElementById('edit_date').value       = ev.event_date;
    document.getElementById('edit_end_date').value   = ev.end_date || '';
    document.getElementById('edit_time').value       = ev.event_time ? ev.event_time.substring(0,5) : '';
    document.getElementById('edit_location').value   = ev.location || '';
    document.getElementById('edit_type').value       = ev.event_type;
    document.getElementById('edit_audience').value   = ev.target_audience;
    document.getElementById('edit_holiday').checked  = ev.is_holiday == '1';
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>
</body>
</html>
