<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

$user = require_user_login();
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $receiverId = (int) ($_POST['receiver_id'] ?? 0);
    $messageText = trim($_POST['message_text'] ?? '');

    if ($receiverId <= 0 || $messageText === '') {
        set_flash('error', 'Choose a receiver and write a message.');
        redirect('messages.php');
    }

    $statement = $pdo->prepare('
        INSERT INTO Messages (SenderID, ReceiverID, MessageText)
        VALUES (?, ?, ?)
    ');
    $statement->execute([(int) $user['UserID'], $receiverId, $messageText]);
    set_flash('success', 'Message sent.');
    redirect('messages.php');
}

$userListStatement = $pdo->prepare('SELECT UserID, FullName, Email FROM Users WHERE UserID <> ? ORDER BY FullName ASC');
$userListStatement->execute([(int) $user['UserID']]);
$users = $userListStatement->fetchAll();

$statement = $pdo->prepare('
    SELECT m.*, sender.FullName AS SenderName, receiver.FullName AS ReceiverName
    FROM Messages m
    JOIN Users sender ON sender.UserID = m.SenderID
    JOIN Users receiver ON receiver.UserID = m.ReceiverID
    WHERE m.SenderID = ? OR m.ReceiverID = ?
    ORDER BY m.SentAt DESC
');
$statement->execute([(int) $user['UserID'], (int) $user['UserID']]);
$messages = $statement->fetchAll();

render_app_start(
    'SilverCare Messages',
    'messages',
    'Messages',
    'Talk to other users and care contacts',
    'The current database schema supports user-to-user messaging through sender and receiver IDs.',
    'user',
    $user
);
?>
<section class="page-section split-grid">
    <div class="content-card">
        <div class="section-heading"><div><p class="eyebrow">Conversation log</p><h3>Messages</h3></div></div>
        <div class="message-thread">
            <?php if (!$messages): ?>
                <article class="message-bubble"><p class="small-note">No messages yet.</p></article>
            <?php endif; ?>
            <?php foreach ($messages as $message): ?>
                <?php $isOwn = (int) $message['SenderID'] === (int) $user['UserID']; ?>
                <article class="message-bubble <?= $isOwn ? 'user' : '' ?>">
                    <p><?= e($message['MessageText']) ?></p>
                    <span class="message-meta"><?= e(($isOwn ? 'You' : $message['SenderName']) . ' -> ' . ($isOwn ? $message['ReceiverName'] : 'You') . ' - ' . $message['SentAt']) ?></span>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="content-card">
        <div class="section-heading"><div><p class="eyebrow">Send message</p><h3>New message</h3></div></div>
        <form class="settings-form" method="post">
            <div class="field">
                <label for="receiver_id">Receiver</label>
                <select id="receiver_id" name="receiver_id" required>
                    <option value="">Select user</option>
                    <?php foreach ($users as $recipient): ?>
                        <option value="<?= e((string) $recipient['UserID']) ?>"><?= e($recipient['FullName']) ?> - <?= e($recipient['Email']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field"><label for="message_text">Message</label><textarea id="message_text" name="message_text" required></textarea></div>
            <div class="button-row"><button class="primary-btn" type="submit">Send message</button></div>
        </form>
    </div>
</section>
<?php render_app_end(); ?>
