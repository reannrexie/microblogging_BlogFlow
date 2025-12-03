<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

include_once __DIR__ . '/../../helpers/datetime_helper.php';
$isOwner = isset($post['user_id']) && isset($_SESSION['user']) && $_SESSION['user']['id'] == $post['user_id'];
$loggedInUser = $_SESSION['user'] ?? null;

/* -------------------------------
   MEDIA FILES EXTRACTION FUNCTION
--------------------------------*/
if (!function_exists('getMediaFiles')) {
    function getMediaFiles($mediaPath) {
        if (empty($mediaPath) || $mediaPath === '[]') return [];
        $decoded = json_decode($mediaPath, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return array_values(array_filter($decoded, fn($p)=>!empty($p) && is_string($p)));
        }
        return [];
    }
}

/* -------------------------------
   FORMAT CONTENT
--------------------------------*/
if (!function_exists('formatContent')) {
    function formatContent($content) {
        return nl2br(htmlspecialchars($content ?? ''));
    }
}

/* -------------------------------
   MEDIA URL GENERATOR
--------------------------------*/
if (!function_exists('getMediaUrl')) {
    function getMediaUrl($path) {
        if (!$path || empty(trim($path))) return '';
        $path = ltrim($path, '/\\');
        if (strpos($path, 'public/') === 0) return '/' . $path;
        return '/public/' . ltrim($path, '/');
    }
}

/* -------------------------------
   VIDEO CHECKER
--------------------------------*/
if (!function_exists('isVideo')) {
    function isVideo($file) {
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        return in_array($ext, ['mp4','mov','webm','ogg']);
    }
}
?>
<style>

    /* --- BUTTON STYLES FIX --- */

/* Action buttons (like, comment) */
/* CLEAN ACTION BUTTONS */
.action {
    background: var(--bg-secondary);
    border: 1px solid var(--border);
    color: var(--text-primary);
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 14px;
    border-radius: 30px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.3s ease;
}

.action .icon {
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.3s ease;
}

.action .icon i {
    font-size: 1.1rem;
}

.action:hover {
    background: var(--bg-card);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.action:hover .icon {
    transform: scale(1.2);
}

.action.active {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
    border-color: #ef4444;
}

.action.active .icon i {
    animation: heartBeat 0.6s ease;
}

@keyframes heartBeat {
    0%, 100% { transform: scale(1); }
    25% { transform: scale(1.3); }
    50% { transform: scale(1.1); }
    75% { transform: scale(1.25); }
}

.post-actions {
    display: flex;
    gap: 14px;
    margin-top: 14px;
}
/* --- UNIFIED ACTION BUTTON SIZE --- */
.post-actions .action {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;

    padding: 11px 20px;  /* equal uniform padding */
    min-width: 110px;    /* ensures LIKE and COMMENT same width */

    height: 44px;        /* equal height */
    border-radius: 30px;
    box-sizing: border-box;

    background: var(--bg-secondary);
    border: 1px solid var(--border);
    font-weight: 600;
    font-size: 0.95rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.post-actions .action:hover {
    background: var(--bg-card);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.post-actions .action.active {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
    border-color: #ef4444;
}

/* Repost button active state */
.post-actions .action.repost-btn.reposted {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    border-color: #10b981;
}

/* Bookmark button active state */
.post-actions .action.bookmark-btn.bookmarked {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
    border-color: #f59e0b;
}

/* Share button hover effect */
.post-actions .action.share-btn:hover {
    background: var(--accent);
    color: white;
}

/* Make icons perfectly sized */
.post-actions .action .icon i {
    font-size: 1.1rem;
    transition: transform 0.3s ease;
}


/* Form buttons (comment/reply) */
.btn {
    background: linear-gradient(90deg,#3b82f6,#6366f1);
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 999px;
    font-weight: 700;
    cursor: pointer;
    transition: background 0.2s, transform 0.15s;
    font-size: 0.9rem;
}
.btn:hover {
    background: linear-gradient(90deg,#2563eb,#4f46e5);
    transform: scale(1.05);
}

/* Delete buttons (menu & comment/reply) */
.delete-btn,
.delete {
    background: rgba(248,113,113,0.15);
    color: #f87171;
    border: none;
    padding: 6px 12px;
    border-radius: 12px;
    font-weight: 600;
    cursor: pointer;
    font-size: 0.85rem;
    transition: background 0.2s, color 0.2s;
}
.delete-btn:hover,
.delete:hover {
    background: rgba(248,113,113,0.3);
    color: #ef4444;
}

/* Menu buttons */
.menu-btn {
    background: rgba(59,130,246,0.15);
    border:none;
    border-radius:50%;
    width:36px;
    height:36px;
    display:flex;
    align-items:center;
    justify-content:center;
    color:#bfdbfe;
    cursor:pointer;
    transition: background 0.2s, transform 0.15s;
}
.menu-btn:hover {
    background: rgba(59,130,246,0.3);
    transform: scale(1.1);
}

/* --- Styles (same as your code, plus minor improvements) --- */
.post-card { position: relative; background: var(--bg-card); border-radius: 18px; padding: 1.25rem; box-shadow: var(--shadow); color: var(--text-primary); overflow: hidden; }

/* Remove Repost Link */
.remove-repost-link {
    position: absolute;
    top: 1rem;
    right: 1rem;
    color: var(--text-secondary);
    font-size: 0.875rem;
    cursor: pointer;
    z-index: 10;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    transition: all 0.2s ease;
}

.remove-repost-link:hover {
    color: #ef4444;
    background: rgba(239, 68, 68, 0.1);
}

.remove-repost-link i {
    margin-right: 0.25rem;
}
.post-top { display:flex; justify-content:flex-start; align-items:center; gap:1rem; }
.row-left { display:flex; gap:0.9rem; align-items:center; }
.avatar { width:52px; height:52px; border-radius:50%; background: var(--bg-secondary); display:flex; align-items:center; justify-content:center; overflow:hidden; color: var(--accent); }
.avatar img { width:100%; height:100%; object-fit:cover; }
.user-meta .username { font-weight:700; font-size:1.05rem; cursor: pointer; transition: color 0.2s; }
.user-meta .username:hover { color: var(--accent); }
.user-meta .time { font-size: 0.8rem; color: var(--text-secondary); }
.location { font-size: 0.8rem; color: var(--text-secondary); margin-top: 2px; display: flex; align-items: center; gap: 4px; }
.location i { font-size: 0.85rem; color: var(--accent); }
/* Redesigned 3-dot menu */
.post-menu {
    position: absolute;
    top: 1rem;
    right: 1rem;
    z-index: 20;
}

.menu-btn {
    background: var(--bg-secondary);
    border: none;
    border-radius: 14px;
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--accent);
    cursor: pointer;
    transition: 0.2s;
}

.menu-btn:hover {
    background: var(--bg-card);
    transform: scale(1.1);
}

/* New animated menu container */
.smooth-menu {
    display: none;
    position: absolute;
    right: 0;
    top: 115%;
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 6px 0;
    width: 170px;
    box-shadow: var(--shadow);
    animation: slideFade 0.18s ease-out;
}

@keyframes slideFade {
    0% { opacity: 0; transform: translateY(-6px); }
    100% { opacity: 1; transform: translateY(0); }
}

/* Menu Container */
.menu-pop {
    display: none;
    position: absolute;
    right: 0;
    top: 110%;
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 6px;            /* ← THIS fixes hover overflow */
    min-width: 165px;
    box-shadow: 0 12px 28px rgba(0,0,0,0.45);
    overflow: hidden;        /* ← Also prevents hover from escaping */
}

/* Menu buttons/links */
.menu-item {
    display: flex;
    align-items: center;
    gap: 10px;
    width: 100%;
    padding: 10px 14px;
    background: transparent;
    color: var(--text-primary);
    font-size: 14px;
    font-weight: 600;
    border: none;
    text-align: left;
    cursor: pointer;
    border-radius: 8px;       /* ← smooth edges inside menu */
    transition: background 0.2s ease, padding-left 0.15s ease;
}

.menu-item:hover {
    background: var(--bg-secondary);
    padding-left: 16px; /* subtle animation, not sagad */
}

/* Delete item emphasis */
.delete-action {
    color: #f87171;
}

.delete-action:hover {
    background: rgba(248,113,113,0.15);
    color: #ef4444;
}
.post-category { font-weight:800; color: var(--accent); margin-bottom:6px; text-transform: uppercase; font-size:0.85rem; letter-spacing:0.08em; }
.post-content { margin-bottom:10px; line-height:1.6; color: var(--text-primary); }
/* MEDIA GRID */
.media-grid { display:grid; gap:8px; margin-top:10px; }
.media-count-1 { grid-template-columns:1fr; }
.media-count-2 { grid-template-columns:repeat(2,1fr); }
.media-count-3 { grid-template-areas:"left right1" "left right2"; grid-template-columns:2fr 1fr; grid-template-rows:1fr 1fr; }
.media-count-3 .media-item:nth-child(1) { grid-area:left; }
.media-count-3 .media-item:nth-child(2) { grid-area:right1; }
.media-count-3 .media-item:nth-child(3) { grid-area:right2; }
.media-count-4 { grid-template-columns:repeat(2,1fr); grid-template-rows:repeat(2,1fr); }
.media-count-5, .media-count-6, .media-count-7, .media-count-8, .media-count-9, .media-count-10 { grid-template-columns:repeat(3,1fr); grid-auto-rows:160px; }
.media-item { width:100%; height:100%; border-radius:12px; object-fit:cover; border:1px solid var(--border); }
.post-actions { display:flex; gap:12px; margin-top:12px; }
.action { background:rgba(59,130,246,0.1); border:none; cursor:pointer; font-weight:600; color:#bfdbfe; display:flex; gap:8px; align-items:center; padding:6px 10px; border-radius:999px; transition: background 0.2s, color 0.2s; }
.action:hover { background:rgba(59,130,246,0.25); }
.action.active { color:#60a5fa; background:rgba(59,130,246,0.35); }
/* comments */
.comments { margin-top:12px; border-top:1px solid var(--border); padding-top:12px; display:none; transition: all 0.2s ease-in-out; min-height:80px; background: var(--bg-secondary); }
.comments.visible { display:block; }
.comment-form { display:flex; gap:8px; align-items:center; margin-bottom:12px; }
.comment-form input { flex:1; padding:10px 12px; border-radius:20px; border:1px solid var(--border); outline:none; background: var(--bg-card); color: var(--text-primary); }
.btn { background:linear-gradient(90deg,#3b82f6,#6366f1); color:white; border:none; padding:8px 14px; border-radius:999px; font-weight:700; cursor:pointer; }
.comment-list .comment { background: var(--bg-card); padding:10px; border-radius:12px; margin-bottom:8px; border:1px solid var(--border); }
.comment-top { display:flex; justify-content:space-between; align-items:center; gap:8px; }
.comment-actions { display:flex; gap:10px; margin-top:6px; color: var(--accent); font-weight:600; cursor:pointer; }
.reply-form { display:flex; gap:8px; margin-top:10px; background: var(--bg-card); padding:10px; border-radius:14px; border:1px solid var(--border); animation:fadeIn 0.25s ease-out; }
.reply-form input { flex:1; padding:10px 12px; border-radius:14px; border:1px solid var(--border); outline:none; background: var(--bg-secondary); color: var(--text-primary); transition:0.3s; }
.reply-form .btn { padding:8px 16px; background:linear-gradient(90deg,#3b82f6,#6366f1); border-radius:14px; font-weight:700; border:none; cursor:pointer; transition:0.3s; }
.replies { margin-left:1.2rem; margin-top:10px; border-left:2px solid var(--border); padding-left:14px; }
.reply-item { background: var(--bg-card); padding:10px; border-radius:12px; border:1px solid var(--border); margin-bottom:8px; animation:fadeIn 0.25s ease-out; }
.reply-top { display:flex; align-items:center; gap:8px; font-weight:700; color: var(--text-primary); }
.reply-item .muted { font-size:0.8rem; color: var(--text-secondary); }
.reply-item .delete { margin-top:6px; color:#f87171; font-weight:600; font-size:0.85rem; cursor:pointer; transition:0.2s; }
.reply-item .delete:hover { color:#ef4444; }
@keyframes fadeIn { from { opacity:0; transform:translateY(5px);} to { opacity:1; transform:translateY(0);} }
.muted { color: var(--text-secondary); font-size:0.85rem; }
</style>

<article class="post-card" id="post-<?= $post['post_id'] ?>">
<?php if (!empty($post['is_repost']) && isset($_SESSION['user']) && isset($post['reposted_by_user_id']) && $_SESSION['user']['id'] == $post['reposted_by_user_id']): ?>
<div class="remove-repost-link" onclick="removeRepost(<?= $post['post_id'] ?>, '<?= htmlspecialchars($post['username'] ?? '', ENT_QUOTES) ?>')">
    <i class="fas fa-times"></i> Remove
</div>
<?php endif; ?>
<div class="post-menu">
    <button class="menu-btn" onclick="toggleMenu(this)">
        <i class="fa fa-ellipsis-h"></i>
    </button>

    <div class="menu-pop smooth-menu">
        <?php if ($isOwner && empty($post['is_repost'])): ?>
            <a href="/posts/edit/<?= $post['post_id'] ?>" class="menu-item">
                <i class="fa fa-edit"></i> Edit Post
            </a>
            <button class="menu-item delete-action" onclick="deletePost(<?= $post['post_id'] ?>)">
                <i class="fa fa-trash"></i> Delete Post
            </button>
        <?php elseif (isset($user['role']) && $user['role'] === 'admin'): ?>
            <!-- Admin Moderation Options -->
            <button class="menu-item delete-action" onclick="adminDeletePost(<?= $post['post_id'] ?>, '<?= htmlspecialchars($post['username']) ?>')">
                <i class="fa fa-shield-alt"></i> Remove Post (Admin)
            </button>
            <button class="menu-item" onclick="hidePost(<?= $post['post_id'] ?>)">
                <i class="fa fa-eye-slash"></i> Hide from my feed
            </button>
        <?php else: ?>
            <button class="menu-item" onclick="hidePost(<?= $post['post_id'] ?>)">
                <i class="fa fa-eye-slash"></i> Hide post
            </button>
            <button class="menu-item" onclick="reportPost(<?= $post['post_id'] ?>)">
                <i class="fa fa-flag"></i> Report post
            </button>
        <?php endif; ?>
    </div>
</div>

<header class="post-top">
    <div class="row-left">
        <div class="avatar">
            <?php if (!empty($post['avatar'])): ?>
                <img src="<?= htmlspecialchars($post['avatar']) ?>" alt="avatar">
            <?php else: ?>
                <i class="fa fa-user"></i>
            <?php endif; ?>
        </div>
        <div class="user-meta">
            <a href="<?= site_url('users/view/' . ($post['user_id'] ?? '')) ?>" class="username" style="text-decoration: none; color: inherit;">
                <?= htmlspecialchars($post['username'] ?? 'Unknown') ?>
                <?php if (($post['is_verifiedd'] ?? 0) == 1): ?>
                    <i class="fas fa-check-circle" style="color: #3b82f6; font-size: 0.9rem; margin-left: 0.25rem;" title="Verified"></i>
                <?php endif; ?>
            </a>
            <div class="time"><?= format_manila_datetime($post['created_at']) ?></div>
            <?php if (!empty($post['city']) || !empty($post['country'])): ?>
                <div class="location">
                    <i class="fa fa-map-marker-alt"></i>
                    <?= htmlspecialchars(implode(', ', array_filter([$post['city'],$post['country']]))) ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</header>

<div class="post-body">
    <?php if (!empty($post['category'])): ?>
        <div class="post-category"><?= htmlspecialchars($post['category']) ?></div>
    <?php endif; ?>
    <div class="post-content" style="font-family:'<?= trim(explode(',', $post['font_family'] ?? 'Arial, sans-serif')[0]) ?>',sans-serif;">
        <?= formatContent($post['content'] ?? '') ?>
    </div>

    <?php $mediaFiles = getMediaFiles($post['media_path'] ?? '');
    if (!empty($mediaFiles)): ?>
    <div class="media-grid media-count-<?= count($mediaFiles) ?>">
        <?php foreach ($mediaFiles as $mediaPath):
            $ext=strtolower(pathinfo($mediaPath, PATHINFO_EXTENSION));
            $isVideo=in_array($ext,['mp4','webm','ogg','mov']);
            $mediaUrl=getMediaUrl($mediaPath);
        ?>
        <?php if ($isVideo): ?>
            <video controls class="media-item"><source src="<?= $mediaUrl ?>" type="video/<?= $ext ?>">Your browser does not support video.</video>
        <?php else: ?>
            <img src="<?= $mediaUrl ?>" class="media-item" alt="Post media" onclick="openLightbox('<?= addslashes($mediaUrl) ?>')" style="cursor:pointer;">
        <?php endif; ?>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<footer class="post-actions">

    <?php if (($_SESSION['user']['role'] ?? '') !== 'admin'): ?>
    <!-- LIKE BUTTON -->
    <form method="POST" action="/posts/<?= $post['post_id'] ?>/like" style="display:inline">
        <button type="submit" class="action <?= !empty($post['is_liked'])?'active':'' ?>">
            <span class="icon">
                <i class="<?= !empty($post['is_liked']) ? 'fas fa-heart' : 'far fa-heart' ?>"></i>
            </span>
            <span><?= $post['like_count'] ?? 0 ?></span>
        </button>
    </form>

    <!-- COMMENT BUTTON -->
    <button type="button" class="action comment-toggle" data-post-id="<?= $post['post_id'] ?>">
        <span class="icon">
            <i class="far fa-comment-dots"></i>
        </span>
        <span><?= !empty($post['comments']) ? count($post['comments']) : 0 ?></span>
    </button>
    <?php else: ?>
    <!-- ADMIN VIEW ONLY - No interaction -->
    <div class="action" style="cursor: default; opacity: 0.5;">
        <span class="icon">
            <i class="far fa-heart"></i>
        </span>
        <span><?= $post['like_count'] ?? 0 ?></span>
    </div>
    <div class="action" style="cursor: default; opacity: 0.5;">
        <span class="icon">
            <i class="far fa-comment-dots"></i>
        </span>
        <span><?= !empty($post['comments']) ? count($post['comments']) : 0 ?></span>
    </div>
    <?php endif; ?>

    <?php if (($_SESSION['user']['role'] ?? '') !== 'admin'): ?>
    <!-- REPOST BUTTON -->
    <button type="button" class="action repost-btn <?= !empty($post['is_reposted']) ? 'reposted' : '' ?>" onclick="repostPost(<?= $post['post_id'] ?>, '<?= htmlspecialchars($post['username'] ?? '', ENT_QUOTES) ?>')">
        <span class="icon">
            <i class="fas fa-retweet"></i>
        </span>
        <span class="repost-count-<?= $post['post_id'] ?>"><?= $post['repost_count'] ?? 0 ?></span>
    </button>

    <!-- BOOKMARK BUTTON -->
    <button type="button" class="action bookmark-btn" onclick="toggleBookmark(<?= $post['post_id'] ?>)">
        <span class="icon">
            <i class="far fa-bookmark bookmark-icon-<?= $post['post_id'] ?>"></i>
        </span>
    </button>

    <!-- SHARE BUTTON -->
    <button type="button" class="action share-btn" onclick="sharePost(<?= $post['post_id'] ?>, '<?= htmlspecialchars($post['content'] ?? '', ENT_QUOTES) ?>')">
        <span class="icon">
            <i class="fas fa-share-alt"></i>
        </span>
    </button>
    <?php else: ?>
    <!-- ADMIN VIEW ONLY - Disabled buttons -->
    <div class="action" style="cursor: default; opacity: 0.5;">
        <span class="icon">
            <i class="fas fa-retweet"></i>
        </span>
        <span>0</span>
    </div>
    <div class="action" style="cursor: default; opacity: 0.5;">
        <span class="icon">
            <i class="far fa-bookmark"></i>
        </span>
    </div>
    <div class="action" style="cursor: default; opacity: 0.5;">
        <span class="icon">
            <i class="fas fa-share-alt"></i>
        </span>
    </div>
    <?php endif; ?>

</footer>


<!-- Comments -->
<div class="comments" id="comments-<?= $post['post_id'] ?>">
    <?php if (($_SESSION['user']['role'] ?? '') !== 'admin'): ?>
    <form class="comment-form" method="POST" action="/posts/<?= $post['post_id'] ?>/comment">
        <input type="text" name="content" placeholder="Write a comment..." required>
        <button type="submit" class="btn">Comment</button>
    </form>
    <?php endif; ?>

    <?php if(!empty($post['comments'])): ?>
    <div class="comment-list">
        <?php foreach($post['comments'] as $c): ?>
        <div class="comment" id="comment-<?= $c['comment_id'] ?>">
            <div class="comment-top">
                <strong><?= htmlspecialchars($c['username']??'Unknown') ?></strong>
                <div class="muted"><?= format_manila_datetime($c['created_at']) ?></div>
            </div>
            <div class="comment-body"><?= formatContent($c['content']??'') ?></div>
            <div class="comment-actions">
                <span class="reply" onclick="openReplyForm(<?= $c['comment_id'] ?>)">Reply</span>
                <?php if(($c['user_id']??0)===($loggedInUser['id']??0) || ($loggedInUser['role']??'')==='admin'): ?>
                <form method="POST" action="/comments/<?= $c['comment_id'] ?>/delete" style="display:inline">
                    <button type="button" class="delete" onclick="confirmDeleteComment(<?= $c['comment_id'] ?>, this.closest('form'))">Delete</button>
                </form>
                <?php endif; ?>
            </div>
            <?php if(!empty($c['replies'])): ?>
            <div class="replies">
                <?php foreach($c['replies'] as $r): ?>
                <div class="reply-item" id="reply-<?= $r['reply_id'] ?>">
                    <div class="reply-top">
                        <strong><?= htmlspecialchars($r['username']??'Unknown') ?></strong>
                        <span class="muted"><?= format_manila_datetime($r['created_at']) ?></span>
                    </div>
                    <div><?= formatContent($r['content']??'') ?></div>
                    <?php if(($r['user_id']??0)===($loggedInUser['id']??0) || ($loggedInUser['role']??'')==='admin'): ?>
                    <form method="POST" action="/replies/<?= $r['reply_id'] ?>/delete">
                        <button type="button" class="delete" onclick="confirmDeleteReply(<?= $r['reply_id'] ?>, this.closest('form'))">Delete</button>
                    </form>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="comment-list"><div class="muted" style="padding:8px;">No comments yet. Be the first to comment!</div></div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('click', function(e) {
    const button = e.target.closest('.comment-toggle');
    if (button) {
        const postId = button.dataset.postId;
        const commentsDiv = document.getElementById('comments-' + postId);
        if (commentsDiv) {
            commentsDiv.classList.toggle('visible');
        }
    }
});

function openReplyForm(id){
    // Check if user is admin - admins can't reply
    <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
        return; // Admin cannot reply
    <?php endif; ?>
    
    let box=document.getElementById('reply-box-'+id);
    if(!box){
        // create a temporary reply form if not exists
        box=document.createElement('form');
        box.id='reply-box-'+id;
        box.className='reply-form';
        box.method='POST';
        box.action='/comments/'+id+'/reply';
        box.innerHTML='<input type="text" name="content" placeholder="Write a reply..." required><button type="submit" class="btn">Reply</button>';
        const comment=document.getElementById('comment-'+id);
        comment.appendChild(box);
    }
    box.style.display=(box.style.display==='flex' || box.style.display==='')?'flex':'none';
}

function deletePost(postId){
    showConfirmModal('Delete Post', 'Are you sure you want to delete this post?', function() {
        fetch('/posts/delete/'+postId,{
            method:'GET',
            credentials:'include',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res=>res.json()).then(data=>{
            if(data.success){
                const postElem=document.getElementById('post-'+postId);
                if(postElem)postElem.remove();
                if(data.redirect)window.location.href=data.redirect;
            }
        }).catch(err=>{console.error(err);});
    });
}

function toggleMenu(button){
    const menu=button.nextElementSibling;
    const isOpen=menu.style.display==='block';
    document.querySelectorAll('.menu-pop').forEach(m=>{if(m!==menu)m.style.display='none';});
    menu.style.display=isOpen?'none':'block';
}

document.addEventListener('click',function(e){
    if(!e.target.closest('.post-menu'))document.querySelectorAll('.menu-pop').forEach(menu=>menu.style.display='none');
});

// Hide Post Function
function hidePost(postId) {
    showConfirmModal('Hide Post', 'Hide this post? You won\'t see it in your feed anymore.', function() {
        const postElem = document.getElementById('post-' + postId);
        if(postElem) {
            postElem.style.transition = 'all 0.3s ease';
            postElem.style.opacity = '0';
            postElem.style.transform = 'scale(0.95)';
            
            setTimeout(() => {
                postElem.style.display = 'none';
                // Store hidden post in localStorage
                let hiddenPosts = JSON.parse(localStorage.getItem('hiddenPosts') || '[]');
                if(!hiddenPosts.includes(postId)) {
                    hiddenPosts.push(postId);
                    localStorage.setItem('hiddenPosts', JSON.stringify(hiddenPosts));
                }
            }, 300);
        }
    });
}

// Report Post Function
function reportPost(postId) {
    showReportModal(postId);
}

// Check for hidden posts on page load
document.addEventListener('DOMContentLoaded', function() {
    const hiddenPosts = JSON.parse(localStorage.getItem('hiddenPosts') || '[]');
    hiddenPosts.forEach(postId => {
        const postElem = document.getElementById('post-' + postId);
        if(postElem) postElem.style.display = 'none';
    });
    
    // Load bookmarked posts
    loadBookmarks();
    loadRepostCounts();
});

// Repost Function
async function repostPost(postId, username) {
    const button = event.target.closest('.repost-btn');
    const icon = button.querySelector('i');
    const countSpan = button.querySelector('span:last-child');
    
    try {
        const response = await fetch(`/posts/${postId}/repost`, {
            method: 'POST',
            credentials: 'include',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        const result = await response.json();
        
        if (result.success) {
            // Update UI based on action
            if (result.action === 'added') {
                button.classList.add('reposted');
                icon.style.transform = 'rotate(180deg)';
                showConfirmModal('Reposted', `You reposted ${username}'s post!`, function() {}, 'OK', '');
            } else {
                button.classList.remove('reposted');
                icon.style.transform = 'rotate(0deg)';
                showConfirmModal('Repost Removed', `You removed the repost of ${username}'s post!`, function() {}, 'OK', '');
            }
            
            // Update count
            countSpan.textContent = result.count;
        } else {
            showConfirmModal('Error', result.message || 'Failed to toggle repost', function() {}, 'OK', '');
        }
    } catch (error) {
        console.error('Repost error:', error);
        showConfirmModal('Error', 'An error occurred while processing your repost', function() {}, 'OK', '');
    }
}

// Remove Repost Function
async function removeRepost(postId, username) {
    showConfirmModal(
        'Remove Repost',
        `Are you sure you want to remove this repost from ${username}?`,
        async function() {
            try {
                const response = await fetch(`/posts/${postId}/repost`, {
                    method: 'POST',
                    credentials: 'include',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                
                const result = await response.json();
                
                if (result.success && result.action === 'removed') {
                    // Remove the post card from DOM (works for both main post-{id} and repost-{id})
                    const postCard = document.getElementById(`post-${postId}`) || document.getElementById(`repost-${postId}`);
                    if (postCard) {
                        // Also remove the repost indicator if it exists
                        const repostIndicator = postCard.previousElementSibling;
                        if (repostIndicator && repostIndicator.classList && repostIndicator.classList.contains('repost-indicator')) {
                            repostIndicator.style.transition = 'opacity 0.3s ease';
                            repostIndicator.style.opacity = '0';
                            setTimeout(() => {
                                repostIndicator.remove();
                            }, 300);
                        }
                        
                        postCard.style.transition = 'opacity 0.3s ease';
                        postCard.style.opacity = '0';
                        setTimeout(() => {
                            postCard.remove();
                        }, 300);
                    }
                    showConfirmModal('Success', 'Repost removed successfully!', function() {}, 'OK', '');
                } else {
                    showConfirmModal('Error', result.message || 'Failed to remove repost', function() {}, 'OK', '');
                }
            } catch (error) {
                console.error('Remove repost error:', error);
                showConfirmModal('Error', 'An error occurred while removing the repost', function() {}, 'OK', '');
            }
        },
        'Remove',
        'Cancel'
    );
}

// Toggle Favorite Function
function toggleBookmark(postId) {
    const button = event.target.closest('.bookmark-btn');
    const icon = button.querySelector('i');
    
    let bookmarks = JSON.parse(localStorage.getItem('bookmarks') || '[]');
    
    if(bookmarks.includes(postId)) {
        // Remove favorite
        bookmarks = bookmarks.filter(id => id !== postId);
        icon.classList.remove('fas');
        icon.classList.add('far');
        button.classList.remove('bookmarked');
        showConfirmModal('Favorite Removed', 'Post removed from favorites', function() {}, 'OK', '');
    } else {
        // Add favorite
        bookmarks.push(postId);
        icon.classList.remove('far');
        icon.classList.add('fas');
        button.classList.add('bookmarked');
        showConfirmModal('Favorited', 'Post added to favorites!', function() {}, 'OK', '');
    }
    
    localStorage.setItem('bookmarks', JSON.stringify(bookmarks));
}

// Share Post Function
function sharePost(postId, content) {
    const url = window.location.origin + '/users/user-page?post_id=' + postId;
    const text = content.substring(0, 100) + (content.length > 100 ? '...' : '');
    
    // Check if Web Share API is supported
    if (navigator.share) {
        navigator.share({
            title: 'BlogFlow Post',
            text: text,
            url: url
        }).then(() => {
            console.log('Shared successfully');
        }).catch((error) => {
            console.log('Error sharing:', error);
            fallbackShare(url, text);
        });
    } else {
        fallbackShare(url, text);
    }
}

function fallbackShare(url, text) {
    const shareOptions = `
Share this post:

1. Copy link
2. Share on Facebook
3. Share on Twitter
4. Share via Email

Enter option (1-4):`;
    
    const choice = prompt(shareOptions);
    
    switch(choice) {
        case '1':
            // Copy to clipboard
            navigator.clipboard.writeText(url).then(() => {
                alert('Link copied to clipboard!');
            });
            break;
        case '2':
            // Facebook
            window.open(`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`, '_blank');
            break;
        case '3':
            // Twitter
            window.open(`https://twitter.com/intent/tweet?url=${encodeURIComponent(url)}&text=${encodeURIComponent(text)}`, '_blank');
            break;
        case '4':
            // Email
            window.location.href = `mailto:?subject=Check out this post&body=${encodeURIComponent(text + '\n\n' + url)}`;
            break;
        default:
            if(choice) alert('Invalid option');
    }
}

// Load bookmarks on page load
function loadBookmarks() {
    const bookmarks = JSON.parse(localStorage.getItem('bookmarks') || '[]');
    bookmarks.forEach(postId => {
        const icon = document.querySelector(`.bookmark-icon-${postId}`);
        if(icon) {
            icon.classList.remove('far');
            icon.classList.add('fas');
            icon.closest('.bookmark-btn').classList.add('bookmarked');
        }
    });
}

// Load repost counts on page load
function loadRepostCounts() {
    const reposts = JSON.parse(localStorage.getItem('reposts') || '{}');
    Object.keys(reposts).forEach(postId => {
        const countSpan = document.querySelector(`.repost-count-${postId}`);
        const button = countSpan?.closest('.repost-btn');
        if(countSpan) {
            const currentCount = parseInt(countSpan.textContent) || 0;
            countSpan.textContent = currentCount + 1;
        }
        if(button) {
            button.classList.add('reposted');
            button.querySelector('i').style.transform = 'rotate(180deg)';
        }
    });
}

// Photo Lightbox Functions
function openLightbox(src) {
    document.getElementById('lightboxImage').src = src;
    document.getElementById('photoLightbox').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    document.getElementById('photoLightbox').style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Close lightbox on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeLightbox();
});
</script>

<!-- Photo Lightbox Modal -->
<div id="photoLightbox" class="photo-lightbox" onclick="closeLightbox()">
    <span class="lightbox-close" onclick="closeLightbox()">&times;</span>
    <img id="lightboxImage" class="lightbox-image" onclick="event.stopPropagation()" alt="Full size image">
</div>

<style>
.photo-lightbox {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.95);
    z-index: 1000;
    justify-content: center;
    align-items: center;
    backdrop-filter: blur(10px);
}

.lightbox-image {
    max-width: 90%;
    max-height: 90vh;
    object-fit: contain;
    border-radius: 8px;
    box-shadow: 0 10px 50px rgba(0, 0, 0, 0.5);
}

.lightbox-close {
    position: absolute;
    top: 20px;
    right: 40px;
    font-size: 50px;
    color: white;
    cursor: pointer;
    font-weight: 300;
    transition: all 0.3s ease;
    z-index: 1001;
    line-height: 1;
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.1);
}

.lightbox-close:hover {
    background: rgba(255, 255, 255, 0.2);
    transform: rotate(90deg);
}
</style>

<script>
// Delete Comment with Modal
function confirmDeleteComment(commentId, form) {
    showConfirmModal('Delete Comment', 'Are you sure you want to delete this comment?', function() {
        form.submit();
    });
}

// Delete Reply with Modal
function confirmDeleteReply(replyId, form) {
    showConfirmModal('Delete Reply', 'Are you sure you want to delete this reply?', function() {
        form.submit();
    });
}

// Admin Delete Post Function
function adminDeletePost(postId, username) {
    showConfirmModal(
        'Remove Post (Admin Action)', 
        'Remove @' + username + '\'s post for violating Community Guidelines?\n\nThe user will be notified that their post was removed.', 
        function() {
            fetch('/posts/delete/' + postId, {
                method: 'GET',
                credentials: 'include',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => res.json()).then(data => {
                if(data.success) {
                    const postElem = document.getElementById('post-' + postId);
                    if(postElem) {
                        postElem.style.transition = 'all 0.3s ease';
                        postElem.style.opacity = '0';
                        postElem.style.transform = 'scale(0.95)';
                        setTimeout(() => postElem.remove(), 300);
                    }
                    
                    // Show success notification
                    showConfirmModal(
                        'Post Removed',
                        'The post has been removed and the user has been notified.',
                        function() {},
                        'OK',
                        ''
                    );
                }
            }).catch(err => {
                console.error(err);
            });
        },
        'Remove Post',
        'Cancel'
    );
}
</script>
