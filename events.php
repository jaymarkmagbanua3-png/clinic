<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); exit;
}

$role     = $_SESSION['role'] ?? 'student';
$user_id  = $_SESSION['user_id'];

// Only show events relevant to this user's role
$audience_filter = "target_audience IN ('All'";
if ($role === 'student') $audience_filter .= ", 'Students'";
if ($role === 'teacher') $audience_filter .= ", 'Teachers'";
if ($role === 'parent')  $audience_filter .= ", 'Parents'";
$audience_filter .= ")";

// Current month/year for calendar
$month = isset($_GET['month']) ? intval($_GET['month']) : intval(date('m'));
$year  = isset($_GET['year'])  ? intval($_GET['year'])  : intval(date('Y'));
if ($month < 1) { $month = 12; $year--; }
if ($month > 12){ $month = 1;  $year++; }

// Get all events for current month
$events_q = $conn->query("
    SELECT * FROM school_events
    WHERE YEAR(event_date) = $year AND MONTH(event_date) = $month
    AND $audience_filter
    ORDER BY event_date ASC
");
$events_by_day = [];
while ($ev = $events_q->fetch_assoc()) {
    $day = intval(date('j', strtotime($ev['event_date'])));
    $events_by_day[$day][] = $ev;
}

// Upcoming events list (next 60 days)
$upcoming_q = $conn->query("
    SELECT * FROM school_events
    WHERE event_date >= CURDATE() AND event_date <= DATE_ADD(CURDATE(), INTERVAL 60 DAY)
    AND $audience_filter
    ORDER BY event_date ASC
    LIMIT 10
");

$type_colors = [
    'Holiday'=>'danger','Exam'=>'warning','Meeting'=>'info','Seminar'=>'secondary',
    'Sports'=>'success','Cultural'=>'primary','Announcement'=>'dark','Other'=>'light'
];
$type_icons = [
    'Holiday'=>'🎉','Exam'=>'📝','Meeting'=>'🤝','Seminar'=>'🎓',
    'Sports'=>'⚽','Cultural'=>'🎭','Announcement'=>'📢','Other'=>'📌'
];

// Build calendar
$first_day     = mktime(0,0,0,$month,1,$year);
$days_in_month = cal_days_in_month(CAL_GREGORIAN,$month,$year);
$start_weekday = intval(date('w',$first_day)); // 0=Sun
$month_name    = date('F Y', $first_day);
$prev_month    = $month-1 < 1  ? 12 : $month-1;
$prev_year     = $month-1 < 1  ? $year-1 : $year;
$next_month    = $month+1 > 12 ? 1  : $month+1;
$next_year     = $month+1 > 12 ? $year+1 : $year;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>School Events Calendar</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
body { background:#f0f4f8; }
.calendar-header { background: linear-gradient(135deg,#667eea 0%,#764ba2 100%); color:white; border-radius:12px 12px 0 0; padding:18px 24px; }
.calendar-wrapper { overflow-x: auto; -webkit-overflow-scrolling: touch; width: 100%; }
.calendar-grid  { display:grid; grid-template-columns:repeat(7,1fr); min-width: 700px; border-left:1px solid #e9ecef; border-top:1px solid #e9ecef; background:white; }
.cal-day-name   { background:#f8f9fa; text-align:center; font-weight:600; font-size:13px; color:#6c757d; padding:8px; border-right:1px solid #e9ecef; border-bottom:1px solid #e9ecef; }
.cal-day        { min-height:90px; padding:6px; border-right:1px solid #e9ecef; border-bottom:1px solid #e9ecef; position:relative; }
.cal-day:hover  { background:#f8f9fa; }
.cal-day.today  { background:#fff3cd; }
.cal-day.empty  { background:#fafafa; }
.cal-day.holiday{ background:#fff0f0; }
.cal-num        { font-weight:700; font-size:14px; color:#333; margin-bottom:3px; }
.cal-num.today-num { background:#667eea; color:white; border-radius:50%; width:26px; height:26px; display:flex; align-items:center; justify-content:center; }
.cal-event      { font-size:10px; padding:2px 5px; border-radius:4px; margin-bottom:2px; overflow:hidden; white-space:nowrap; text-overflow:ellipsis; cursor:pointer; color:white; }
.badge-pill     { font-size:11px; padding:4px 10px; border-radius:20px; }
.event-card     { border-radius:10px; border:none; box-shadow:0 2px 12px rgba(0,0,0,.08); margin-bottom:12px; transition:.2s; }
.event-card:hover { transform:translateY(-2px); box-shadow:0 6px 20px rgba(0,0,0,.12); }
.event-card .date-badge { font-size:13px; background:#f0f4f8; border-radius:8px; padding:6px 12px; text-align:center; min-width:56px; }
.event-card .date-badge .day  { font-size:22px; font-weight:700; line-height:1; color:#667eea; }
.event-card .date-badge .mon  { font-size:11px; color:#888; }
.sidebar-card { border:none; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,.08); }
</style>
</head>
<body>
<?php include 'includes/header.php'; ?>

<h2 class="mb-1">📅 School Events Calendar</h2>
<p class="text-muted mb-4">Stay up to date with upcoming school activities, exams, and holidays.</p>

<div class="row g-4">
<!-- Calendar -->
<div class="col-lg-8">
<div class="card" style="border-radius:12px;overflow:hidden;">
    <div class="calendar-header d-flex justify-content-between align-items-center">
        <a href="?month=<?= $prev_month ?>&year=<?= $prev_year ?>" class="btn btn-sm btn-light"><i class="fas fa-chevron-left"></i></a>
        <h5 class="mb-0 fw-bold"><?= $month_name ?></h5>
        <a href="?month=<?= $next_month ?>&year=<?= $next_year ?>" class="btn btn-sm btn-light"><i class="fas fa-chevron-right"></i></a>
    </div>

    <div class="calendar-wrapper">
        <div class="calendar-grid">
            <?php foreach(['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $d): ?>
        <div class="cal-day-name"><?= $d ?></div>
        <?php endforeach; ?>

        <?php for($i=0;$i<$start_weekday;$i++): ?><div class="cal-day empty"></div><?php endfor; ?>

        <?php for($day=1;$day<=$days_in_month;$day++):
            $is_today   = ($day==intval(date('j')) && $month==intval(date('m')) && $year==intval(date('Y')));
            $has_holiday= isset($events_by_day[$day]) && array_filter($events_by_day[$day], fn($e)=>$e['is_holiday']);
            $cls = $is_today ? 'today' : ($has_holiday ? 'holiday' : '');
        ?>
        <div class="cal-day <?= $cls ?>">
            <div class="cal-num <?= $is_today?'today-num':'' ?>"><?= $day ?></div>
            <?php if (isset($events_by_day[$day])): foreach($events_by_day[$day] as $ev):
                $c = $type_colors[$ev['event_type']] ?? 'secondary'; ?>
                <div class="cal-event bg-<?= $c ?>" title="<?= htmlspecialchars($ev['title']) ?>"
                     onclick="showEventDetail(<?= htmlspecialchars(json_encode($ev)) ?>)">
                    <?= ($ev['event_type']==='Holiday'?'🎉':($ev['is_holiday']?'🚩':'')) ?> <?= htmlspecialchars(substr($ev['title'],0,18)) ?>
                </div>
            <?php endforeach; endif; ?>
        </div>
        <?php endfor; ?>
        </div>
    </div>

    <!-- Legend -->
    <div class="p-3 border-top d-flex flex-wrap gap-2">
        <?php foreach($type_colors as $type=>$color): ?>
        <span class="badge bg-<?= $color ?> badge-pill"><?= $type_icons[$type] ?> <?= $type ?></span>
        <?php endforeach; ?>
        <span class="ms-3 text-muted small">🟡 = Today &nbsp; 🔴 = Holiday/No-Class</span>
    </div>
</div>
</div>

<!-- Sidebar -->
<div class="col-lg-4">
    <div class="sidebar-card card p-3 mb-4">
        <h6 class="fw-bold mb-3"><i class="fas fa-clock text-primary"></i> Upcoming Events (60 days)</h6>
        <?php if ($upcoming_q->num_rows > 0): while($ev = $upcoming_q->fetch_assoc()):
            $c = $type_colors[$ev['event_type']] ?? 'secondary'; ?>
        <div class="event-card card mb-2">
            <div class="card-body py-2 px-3 d-flex gap-3 align-items-center">
                <div class="date-badge">
                    <div class="day"><?= date('d', strtotime($ev['event_date'])) ?></div>
                    <div class="mon"><?= date('M', strtotime($ev['event_date'])) ?></div>
                </div>
                <div>
                    <div class="fw-semibold" style="font-size:13px"><?= htmlspecialchars($ev['title']) ?></div>
                    <span class="badge bg-<?= $c ?> badge-pill"><?= $type_icons[$ev['event_type']] ?> <?= $ev['event_type'] ?></span>
                    <?php if ($ev['is_holiday']): ?><span class="badge bg-danger badge-pill">🚩 No Class</span><?php endif; ?>
                    <?php if ($ev['location']): ?><div class="text-muted" style="font-size:11px"><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($ev['location']) ?></div><?php endif; ?>
                </div>
            </div>
        </div>
        <?php endwhile; else: ?>
        <p class="text-muted text-center py-3">No upcoming events in the next 60 days.</p>
        <?php endif; ?>
    </div>

    <?php if ($role === 'admin'): ?>
    <div class="sidebar-card card p-3 text-center">
        <h6 class="fw-bold">Admin Tools</h6>
        <a href="admin/manage_events.php" class="btn btn-danger w-100 mb-2"><i class="fas fa-calendar-plus"></i> Manage Events</a>
    </div>
    <?php endif; ?>
</div>
</div>

<!-- Event Detail Modal -->
<div class="modal fade" id="eventModal" tabindex="-1">
<div class="modal-dialog">
<div class="modal-content border-0" style="border-radius:16px">
<div class="modal-header" id="eventModalHeader">
    <h5 class="modal-title" id="eventModalTitle"></h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body" id="eventModalBody"></div>
<div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button></div>
</div></div></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const typeColors = {
    Holiday:'danger',Exam:'warning',Meeting:'info',Seminar:'secondary',
    Sports:'success',Cultural:'primary',Announcement:'dark',Other:'secondary'
};
const typeIcons = {
    Holiday:'🎉',Exam:'📝',Meeting:'🤝',Seminar:'🎓',
    Sports:'⚽',Cultural:'🎭',Announcement:'📢',Other:'📌'
};
function showEventDetail(ev) {
    const c = typeColors[ev.event_type] || 'secondary';
    const icon = typeIcons[ev.event_type] || '📌';
    document.getElementById('eventModalHeader').className = 'modal-header bg-' + c + ' text-white';
    document.getElementById('eventModalTitle').innerHTML = icon + ' ' + ev.title;
    let body = '';
    if (ev.description) body += `<p>${ev.description}</p>`;
    body += `<table class="table table-sm table-borderless">`;
    body += `<tr><td><strong>📅 Date</strong></td><td>${ev.event_date}${ev.end_date && ev.end_date !== ev.event_date ? ' → ' + ev.end_date : ''}</td></tr>`;
    if (ev.event_time) body += `<tr><td><strong>🕐 Time</strong></td><td>${ev.event_time.substring(0,5)}</td></tr>`;
    if (ev.location) body += `<tr><td><strong>📍 Location</strong></td><td>${ev.location}</td></tr>`;
    body += `<tr><td><strong>🏷️ Type</strong></td><td><span class="badge bg-${c}">${icon} ${ev.event_type}</span></td></tr>`;
    body += `<tr><td><strong>👥 For</strong></td><td>${ev.target_audience}</td></tr>`;
    if (ev.is_holiday == 1) body += `<tr><td colspan="2"><span class="badge bg-danger">🚩 No Classes on this Day</span></td></tr>`;
    body += `</table>`;
    document.getElementById('eventModalBody').innerHTML = body;
    new bootstrap.Modal(document.getElementById('eventModal')).show();
}
</script>
<?php include 'includes/footer.php'; ?>
</body>
</html>
