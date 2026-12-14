<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

require_once('connect.php');

$username = trim((string)($_SESSION['account_user'] ?? $_SESSION['username'] ?? $_SESSION['user'] ?? ''));
$accountId = trim((string)($_SESSION['account_id'] ?? ''));

if ($username === '' && $accountId === '') {
    header("Location: index.php?error=login_required");
    exit;
}

// Resolve username if only account_id is in session
if ($username === '' && $accountId !== '') {
    $uStmt = $conn->prepare("SELECT username FROM registration WHERE account_id = ? LIMIT 1");
    if ($uStmt) {
        $uStmt->bind_param("s", $accountId);
        $uStmt->execute();
        $uRes = $uStmt->get_result();
        if ($uRow = $uRes->fetch_assoc()) {
            $username = (string)$uRow['username'];
        }
        $uStmt->close();
    }
}

// Handle client reply POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $replySubject = trim((string)($_POST['subject'] ?? 'Client Support Inquiry'));
    $replyMessage = trim((string)($_POST['message'] ?? ''));

    if ($replyMessage !== '') {
        $senderRole = 'client';
        $insStmt = $conn->prepare("INSERT INTO client_messages (account_id, username, sender_role, subject, message, is_read, created_at) VALUES (?, ?, ?, ?, ?, 0, NOW())");
        if ($insStmt) {
            $insStmt->bind_param("sssss", $accountId, $username, $senderRole, $replySubject, $replyMessage);
            $insStmt->execute();
            $insStmt->close();
        }
        header("Location: messages.php?sent=1");
        exit;
    }
}

// Mark admin messages as read when client opens inbox
$readStmt = $conn->prepare("UPDATE client_messages SET is_read = 1 WHERE username = ? AND sender_role = 'admin' AND is_read = 0");
if ($readStmt) {
    $readStmt->bind_param("s", $username);
    $readStmt->execute();
    $readStmt->close();
}

// Fetch full conversation thread for this client
$messages = [];
$msgStmt = $conn->prepare("SELECT * FROM client_messages WHERE username = ? ORDER BY id ASC");
if ($msgStmt) {
    $msgStmt->bind_param("s", $username);
    $msgStmt->execute();
    $msgRes = $msgStmt->get_result();
    while ($row = $msgRes->fetch_assoc()) {
        $messages[] = $row;
    }
    $msgStmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages &amp; Support | Globe Capital Assets</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: #080808;
            color: #f8f5ec;
            font-family: 'Inter', sans-serif;
        }

        .gca-glass-card {
            background: linear-gradient(145deg, rgba(25, 22, 15, 0.92), rgba(12, 12, 11, 0.96));
            border: 1px solid rgba(214, 181, 109, 0.28);
            box-shadow: 0 22px 50px rgba(0, 0, 0, 0.65);
        }

        .gca-gold-btn {
            background: linear-gradient(135deg, #E9D49A 0%, #D6B56D 55%, #A8873E 100%);
            color: #090806;
            border: 1px solid rgba(233, 212, 154, 0.75);
        }

        .gca-gold-btn:hover {
            filter: brightness(1.06);
        }
    </style>
</head>

<body class="min-h-screen py-10 px-4">
    <div class="max-w-3xl mx-auto">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div>
                <span class="text-xs uppercase tracking-[0.22em] text-[#D6B56D]">Client Support Desk</span>
                <h1 class="text-2xl md:text-3xl font-bold text-[#E9D49A] mt-1" style="font-family:'Playfair Display',serif;">
                    Messages &amp; Direct Support
                </h1>
            </div>
            <a href="http://localhost/globecapital/my-account/portal/index" class="px-4 py-2 rounded-full text-xs font-semibold border border-[#D6B56D]/40 text-[#E9D49A] hover:bg-[#D6B56D]/10">
                &larr; Back to Dashboard
            </a>
        </div>

        <?php if (isset($_GET['sent'])): ?>
            <div class="mb-4 px-4 py-3 rounded-xl bg-emerald-500/15 border border-emerald-400/40 text-emerald-300 text-sm">
                Your reply has been sent to the Globe Capital Assets support team.
            </div>
        <?php endif; ?>

        <div class="gca-glass-card rounded-3xl overflow-hidden">
            <!-- Header -->
            <div class="px-6 py-4 border-b border-[#D6B56D]/20 bg-[#19160f]/90 flex items-center justify-between">
                <div class="text-sm font-semibold text-[#fffaf0]">
                    Globe Capital Assets Concierge
                </div>
                <span class="text-xs text-emerald-400 font-medium">● Active Support Thread</span>
            </div>

            <!-- Thread Messages -->
            <div id="gcaClientThread" class="p-6 space-y-4 max-h-[430px] overflow-y-auto bg-[#080808]/75">
                <?php if (empty($messages)): ?>
                    <div class="text-center py-12 text-sm text-[#968d7a]">
                        No messages yet. Send a note below if you have questions about your portfolio, deposits, or mining hardware orders.
                    </div>
                <?php else: ?>
                    <?php foreach ($messages as $m):
                        $isClient = (($m['sender_role'] ?? 'admin') === 'client');
                    ?>
                        <div class="flex flex-col <?php echo $isClient ? 'items-end' : 'items-start'; ?>">
                            <div class="max-w-[82%] rounded-2xl px-4 py-3 text-sm leading-6 <?php echo $isClient
                                                                                                ? 'bg-[#D6B56D]/20 border border-[#E9D49A]/40 text-[#fffaf0] rounded-br-sm'
                                                                                                : 'bg-white/[0.05] border border-[#D6B56D]/20 text-[#e9dfc8] rounded-bl-sm'; ?>">
                                <?php if (!empty($m['subject'])): ?>
                                    <div class="text-[11px] font-bold uppercase tracking-wider text-[#E9D49A] mb-1">
                                        <?php echo htmlspecialchars((string)$m['subject'], ENT_QUOTES, 'UTF-8'); ?>
                                    </div>
                                <?php endif; ?>
                                <div><?php echo nl2br(htmlspecialchars((string)$m['message'], ENT_QUOTES, 'UTF-8')); ?></div>
                            </div>
                            <div class="text-[11px] text-[#968d7a] mt-1 px-1">
                                <?php echo $isClient ? 'You' : 'Globe Capital Assets Support'; ?> &bull;
                                <?php echo htmlspecialchars((string)$m['created_at'], ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Client Reply Box -->
            <form action="messages.php" method="POST" class="p-5 border-t border-[#D6B56D]/20 bg-[#12100b] space-y-3">
                <input type="text" name="subject" value="Re: Portfolio & Account Support" required
                    class="w-full rounded-xl bg-[#080808] border border-[#D6B56D]/25 px-3.5 py-2 text-xs text-[#fffaf0] focus:outline-none focus:border-[#E9D49A]"
                    placeholder="Subject">
                <textarea name="message" rows="3" required
                    class="w-full rounded-xl bg-[#080808] border border-[#D6B56D]/25 px-3.5 py-2.5 text-sm text-[#fffaf0] focus:outline-none focus:border-[#E9D49A]"
                    placeholder="Type your message or reply to Globe Capital Assets support..."></textarea>
                <div class="flex justify-end">
                    <button type="submit" class="gca-gold-btn px-6 py-2.5 rounded-full text-xs font-bold uppercase tracking-wider">
                        Send Reply
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const clientThread = document.getElementById('gcaClientThread');
        if (clientThread) {
            clientThread.scrollTop = clientThread.scrollHeight;
        }
    </script>
</body>

</html>