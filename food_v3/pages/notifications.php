<?php
$pageTitle = 'Notifications';
require_once '../includes/config.php';
if (!isLoggedIn()) redirect(SITE_URL . '/pages/login.php');
$conn = getDBConnection();
$userId = $_SESSION['user_id'];

// Mark as read
if (isset($_GET['mark_read'])) {
    $nid = (int)$_GET['mark_read'];
    $conn->query("UPDATE notifications SET is_read=1 WHERE id=$nid AND user_id=$userId");
    echo json_encode(['success'=>true]); exit;
}
if (isset($_GET['mark_all'])) {
    $conn->query("UPDATE notifications SET is_read=1 WHERE user_id=$userId");
    redirect(SITE_URL . '/pages/notifications.php');
}

$notifs = $conn->query("SELECT * FROM notifications WHERE user_id=$userId ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
$conn->close();
include '../includes/header.php';
?>

<div class="page-hero">
    <div class="container">
        <h1><?= t('notifications') ?></h1>
        <div class="breadcrumb"><a href="<?= SITE_URL ?>/index.php"><?= t('home') ?></a><span class="sep">/</span><span><?= t('notifications') ?></span></div>
    </div>
</div>
<section class="section">
    <div class="container" style="max-width:700px;">
        <div class="table-card">
            <div class="table-header">
                <h3><?= t('notifications') ?> (<?= count($notifs) ?>)</h3>
                <a href="?mark_all=1" class="btn btn-sm" style="background:var(--bg);border:2px solid var(--border);">Mark All Read</a>
            </div>
            <?php if(empty($notifs)): ?>
            <div style="padding:50px;text-align:center;color:var(--text-light);">
                <div style="font-size:3rem;margin-bottom:12px;">🔔</div>
                <p>No notifications yet.</p>
            </div>
            <?php else: ?>
            <?php foreach($notifs as $n): ?>
            <div class="notification-item <?= !$n['is_read']?'unread':'' ?>" data-id="<?= $n['id'] ?>" onclick="markRead(<?= $n['id'] ?>,this)">
                <div class="notif-icon <?= $n['type'] ?>">
                    <i class="fas <?= $n['type']=='order'?'fa-receipt':($n['type']=='promo'?'fa-tag':'fa-info-circle') ?>"></i>
                </div>
                <div style="flex:1;">
                    <div class="notif-title"><?= htmlspecialchars($n['title']) ?></div>
                    <div class="notif-message"><?= htmlspecialchars($n['message']) ?></div>
                    <div class="notif-time"><i class="fas fa-clock"></i> <?= date('M d, Y \a\t H:i', strtotime($n['created_at'])) ?></div>
                </div>
                <?php if(!$n['is_read']): ?><span style="width:8px;height:8px;background:var(--primary);border-radius:50%;flex-shrink:0;margin-top:6px;"></span><?php endif; ?>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<script>
function markRead(id, el) {
    fetch('<?= SITE_URL ?>/pages/notifications.php?mark_read='+id);
    el.classList.remove('unread');
    el.querySelector('span[style]')?.remove();
}
</script>
<?php include '../includes/footer.php'; ?>
