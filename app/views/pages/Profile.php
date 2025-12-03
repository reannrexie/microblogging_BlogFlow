<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profile</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
/* --- Reset & Body --- */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: sans-serif;
  user-select: none;
  -webkit-user-select: none;
  -moz-user-select: none;
  -ms-user-select: none;
}

html, body {
  width: 100%;
  min-height: 100%;
  background: var(--bg-primary);
  color: var(--text-primary);
  line-height: 1.5;
}

/* --- Main Shell (same as Members page) --- */
.members-shell {
  display: flex;
  flex-direction: column;
  min-height: 100vh;
}

/* --- Page Layout --- */
.page-shell {
    padding: 2rem;
    width: 100%;
}

.page-card {
    background: var(--bg-card);
    padding: 2rem;
    border-radius: 24px;
    max-width: 700px;
    margin: 2rem auto;
    box-shadow: 0 20px 40px var(--shadow);
    border: 1px solid var(--border);
}

/* --- Profile Header --- */
.profile-header {
  display: flex;
  align-items: center;
  gap: 1.5rem;
  padding-bottom: 1.5rem;
  border-bottom: 1px solid var(--border);
}

.profile-avatar {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--accent), var(--accent-hover));
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 2.2rem;
  font-weight: 700;
  color: white;
}

.profile-info h2 {
  margin: 0;
  font-size: 1.8rem;
}

.profile-info p {
  margin: 0.35rem 0;
  color: var(--text-secondary);
}

.profile-bio {
  margin-top: 1.5rem;
  padding: 1rem 1.5rem;
  background: var(--bg-secondary);
  border-left: 3px solid var(--accent);
  border-radius: 8px;
  color: var(--text-primary);
  font-style: italic;
  line-height: 1.6;
}

.role-pill {
  display: inline-flex;
  align-items: center;
  padding: 0.3rem 0.9rem;
  border-radius: 999px;
  background: var(--bg-secondary);
  color: var(--accent);
  font-weight: 600;
  font-size: 0.85rem;
  border: 1px solid var(--border);
}

/* --- Buttons --- */
.profile-actions {
  display: flex;
  flex-wrap: wrap;
  gap: 1rem;
  margin-top: 1.5rem;
}

.btn {
  padding: 0.75rem 1.5rem;
  border-radius: 12px;
  border: none;
  font-weight: 600;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  text-decoration: none;
  transition: all 0.2s;
}

.btn.primary {
  background: linear-gradient(135deg, var(--accent), var(--accent-hover));
  color: white;
}

.btn.primary:hover {
  opacity: 0.9;
}

.btn.ghost {
  background: var(--bg-secondary);
  border: 1px solid var(--border);
  color: var(--text-primary);
}

.btn.ghost:hover {
  background: var(--bg-card);
}

/* Responsive */
@media(max-width:600px){
  .profile-header { flex-direction: column; align-items: flex-start; gap: 1rem; }
}

/* Posts Container */
.posts-container {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
}

/* Profile Tabs */
.profile-tabs {
  display: flex;
  gap: 1rem;
  border-bottom: 2px solid var(--border);
  padding-bottom: 0;
}

.tab-btn {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 1rem 1.5rem;
  background: transparent;
  border: none;
  color: var(--text-secondary);
  font-weight: 600;
  font-size: 1rem;
  cursor: pointer;
  transition: all 0.3s;
  border-bottom: 3px solid transparent;
  margin-bottom: -2px;
}

.tab-btn i {
  font-size: 1.1rem;
}

.tab-btn:hover {
  color: var(--text-primary);
  background: var(--bg-secondary);
}

.tab-btn.active {
  color: var(--accent);
  border-bottom-color: var(--accent);
}

.tab-count {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-width: 24px;
  height: 24px;
  padding: 0 8px;
  background: var(--bg-secondary);
  border-radius: 12px;
  font-size: 0.85rem;
  font-weight: 700;
}

.tab-btn.active .tab-count {
  background: var(--accent);
  color: white;
}

/* Tab Content */
.tab-content {
  display: none;
}

.tab-content.active {
  display: block;
}
</style>
</head>

<body>

<div class="members-shell"> <!-- SAME wrapper as Members page -->

    <?php
    // Save the viewed user data before overriding for Header
    $viewed_user = $user;
    
    // Pass data to Header (needs $user as logged_in_user)
    $user = $logged_in_user ?? null;
    $unreadCount = $unread_notifications ?? 0;
    $notifications = $_SESSION['notifications'] ?? [];
    include_once __DIR__ . '/../components/Header.php';
    
    // Restore the viewed user data
    $user = $viewed_user;
    ?>

    <div class="page-shell">

        <div class="page-card profile-card">

            <h1>Profile</h1>

            <div class="profile-header">
                <div class="profile-avatar">
                    <?= strtoupper(substr($user['username'] ?? 'U', 0, 1)); ?>
                </div>

                <div class="profile-info">
                    <h2>
                        <?= htmlspecialchars($user['username'] ?? 'Unknown'); ?>
                        <?php if (($user['is_verifiedd'] ?? 0) == 1): ?>
                            <i class="fas fa-check-circle" style="color: #3b82f6; font-size: 1.2rem; margin-left: 0.5rem;" title="Verified Account"></i>
                        <?php endif; ?>
                    </h2>
                    <p><?= htmlspecialchars($user['email'] ?? ''); ?></p>
                    <span class="role-pill"><?= htmlspecialchars($user['role'] ?? 'User'); ?></span>
                </div>
            </div>

            <?php if ($is_own_profile ?? true): ?>
            <div class="profile-actions">
                <a href="/admin/members/<?= $user['id'] ?? 0; ?>/edit?self=1" class="btn primary">
                    <i class="fa fa-edit"></i> Edit Profile
                </a>
                <a href="#" class="btn ghost" onclick="showLogoutModal(event)">
                    <i class="fa fa-sign-out"></i> Logout
                </a>
            </div>
            <?php else: ?>
            <div class="profile-actions">
                <a href="/users/user-page" class="btn primary">
                    <i class="fas fa-arrow-left"></i> Back to Feed
                </a>
            </div>
            <?php endif; ?>

            <?php if (!empty($user['bio'])): ?>
            <div class="profile-bio">
                <i class="fas fa-quote-left" style="color: var(--accent); font-size: 0.9rem; margin-right: 0.5rem;"></i>
                <span><?= nl2br(htmlspecialchars($user['bio'])) ?></span>
            </div>
            <?php endif; ?>

        </div>

        <?php if (($_SESSION['user']['role'] ?? '') !== 'admin'): ?>
        <!-- Profile Tabs -->
        <div class="page-card" style="margin-top: 2rem;">
            <div class="profile-tabs">
                <button class="tab-btn active" onclick="showTab('posts')">
                    <i class="fas fa-images"></i> Posts
                </button>
                <button class="tab-btn" onclick="showTab('reposts')">
                    <i class="fas fa-retweet"></i> Reposts
                </button>
                <?php if ($is_own_profile ?? true): ?>
                <button class="tab-btn" onclick="showTab('favorites')">
                    <i class="fas fa-bookmark"></i> Favorites
                </button>
                <?php endif; ?>
            </div>
        </div>

        <!-- Posts Tab Content -->
        <div id="posts-tab" class="tab-content active">
            <?php if (!empty($posts)): ?>
            <div class="page-card" style="margin-top: 1rem;">
                <div class="posts-container">
                    <?php foreach ($posts as $post): ?>
                        <?php include __DIR__ . '/../components/PostCard.php'; ?>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php else: ?>
            <div class="page-card" style="margin-top: 1rem; text-align: center; padding: 3rem 2rem;">
                <i class="fas fa-image" style="font-size: 3rem; color: var(--text-secondary); opacity: 0.3; margin-bottom: 1rem;"></i>
                <h3 style="color: var(--text-secondary); font-weight: 600;">No posts yet</h3>
                <p style="color: var(--text-secondary); margin-top: 0.5rem;">Start sharing your thoughts and experiences!</p>
                <a href="/posts/create" class="btn primary" style="margin-top: 1.5rem;">
                    <i class="fas fa-plus"></i> Create Post
                </a>
            </div>
            <?php endif; ?>
        </div>

        <!-- Reposts Tab Content -->
        <div id="reposts-tab" class="tab-content">
            <div class="page-card" style="margin-top: 1rem;">
                <div id="reposts-container" class="posts-container">
                    <!-- Reposts will be loaded here via JavaScript -->
                </div>
                <div id="no-reposts" style="text-align: center; padding: 3rem 2rem; display: none;">
                    <i class="fas fa-retweet" style="font-size: 3rem; color: var(--text-secondary); opacity: 0.3; margin-bottom: 1rem;"></i>
                    <h3 style="color: var(--text-secondary); font-weight: 600;">No reposts yet</h3>
                    <p style="color: var(--text-secondary); margin-top: 0.5rem;">Posts you repost will appear here</p>
                </div>
            </div>
        </div>

        <!-- Favorites Tab Content -->
        <div id="favorites-tab" class="tab-content">
            <div class="page-card" style="margin-top: 1rem;">
                <div id="favorites-container" class="posts-container">
                    <!-- Favorites will be loaded here via JavaScript -->
                </div>
                <div id="no-favorites" style="text-align: center; padding: 3rem 2rem; display: none;">
                    <i class="fas fa-bookmark" style="font-size: 3rem; color: var(--text-secondary); opacity: 0.3; margin-bottom: 1rem;"></i>
                    <h3 style="color: var(--text-secondary); font-weight: 600;">No favorites yet</h3>
                    <p style="color: var(--text-secondary); margin-top: 0.5rem;">Bookmark posts to save them here</p>
                </div>
            </div>
        </div>
        <?php endif; ?>

    </div>

</div>

<script>
// Tab Switching Function
function showTab(tabName) {
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.remove('active');
    });
    
    // Remove active class from all buttons
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    
    // Show selected tab
    document.getElementById(tabName + '-tab').classList.add('active');
    
    // Add active class to clicked button
    event.target.closest('.tab-btn').classList.add('active');
    
    // Load content based on selected tab
    if(tabName === 'reposts') {
        loadReposts();
    } else if(tabName === 'favorites') {
        loadFavorites();
    }
}

// Load Reposts Function
function loadReposts() {
    const repostsContainer = document.getElementById('reposts-container');
    const noRepostsMsg = document.getElementById('no-reposts');
    
    // Get reposted posts from the server
    const repostedPosts = <?= json_encode($reposted_posts ?? []) ?>;
    
    // Clear container
    repostsContainer.innerHTML = '';
    
    if(repostedPosts.length === 0) {
        noRepostsMsg.style.display = 'block';
        return;
    }
    
    noRepostsMsg.style.display = 'none';
    
    // Display reposted posts with Remove link
    repostedPosts.forEach(post => {
        const postCard = createRepostCard(post);
        repostsContainer.innerHTML += postCard;
    });
}

// Create Repost Card HTML
function createRepostCard(post) {
    const repostDate = new Date(post.reposted_at).toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric'
    });
    
    return `
        <div class="repost-indicator" style="display: flex; align-items: center; gap: 0.5rem; color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 0.5rem;">
            <i class="fas fa-retweet" style="color: var(--accent);"></i>
            <span>You reposted on ${repostDate}</span>
        </div>
        <article class="post-card" id="repost-${post.post_id}" style="opacity: 0.95; position: relative;">
            <div class="remove-repost-link" onclick="removeRepost(${post.post_id}, '${post.username}')" 
                 onmouseover="this.style.color='#ef4444'; this.style.background='rgba(239, 68, 68, 0.1)';" 
                 onmouseout="this.style.color='var(--text-secondary)'; this.style.background='transparent';"
                 style="position: absolute; top: 1rem; right: 1rem; color: var(--text-secondary); font-size: 0.875rem; cursor: pointer; z-index: 10; padding: 0.25rem 0.5rem; border-radius: 4px; transition: all 0.2s ease;">
                <i class="fas fa-times"></i> Remove
            </div>
            <header class="post-top">
                <div class="row-left">
                    <div class="avatar">
                        ${post.avatar ? `<img src="${post.avatar}" alt="avatar">` : '<i class="fa fa-user"></i>'}
                    </div>
                    <div class="user-meta">
                        <a href="/users/view/${post.user_id}" class="username" style="text-decoration: none; color: inherit;">${post.username || 'Unknown'}</a>
                        <div class="time">${post.created_at_formatted || post.created_at}</div>
                        ${post.city || post.country ? `
                        <div class="location">
                            <i class="fa fa-map-marker-alt"></i>
                            ${[post.city, post.country].filter(Boolean).join(', ')}
                        </div>` : ''}
                    </div>
                </div>
            </header>
            <div class="post-body">
                ${post.category ? `<div class="post-category">${post.category}</div>` : ''}
                <div class="post-content">${post.content || ''}</div>
            </div>
            <footer style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--border); color: var(--text-secondary); font-size: 0.9rem;">
                <a href="/users/user-page?post_id=${post.post_id}" style="color: var(--accent); text-decoration: none;">View original post →</a>
            </footer>
        </article>
    `;
}

// Load Favorites Function
async function loadFavorites() {
    const favoritesContainer = document.getElementById('favorites-container');
    const noFavoritesMsg = document.getElementById('no-favorites');
    const bookmarks = JSON.parse(localStorage.getItem('bookmarks') || '[]');
    
    // Clear container
    favoritesContainer.innerHTML = '';
    
    if(bookmarks.length === 0) {
        console.log('No bookmarks found');
        noFavoritesMsg.style.display = 'block';
        return;
    }
    
    // Show loading
    favoritesContainer.innerHTML = '<div style="text-align: center; padding: 2rem; color: var(--text-secondary);"><i class="fas fa-spinner fa-spin"></i> Loading favorites...</div>';
    
    try {
        const response = await fetch('/users/get-favorite-posts', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ post_ids: bookmarks })
        });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const result = await response.json();
        
        if (result.success && result.posts && result.posts.length > 0) {
            favoritesContainer.innerHTML = '';
            noFavoritesMsg.style.display = 'none';
            
            // Display favorite posts
            result.posts.forEach(post => {
                const postCard = createFavoriteCard(post);
                favoritesContainer.innerHTML += postCard;
            });
        } else {
            favoritesContainer.innerHTML = '';
            noFavoritesMsg.style.display = 'block';
        }
    } catch (error) {
        console.error('Error loading favorites:', error);
        favoritesContainer.innerHTML = '<div style="text-align: center; padding: 2rem; color: #ef4444;">Failed to load favorites: ' + error.message + '</div>';
    }
}

// Create Favorite Card HTML
function createFavoriteCard(post) {
    return `
        <div class="favorite-indicator" style="display: flex; align-items: center; gap: 0.5rem; color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 0.5rem;">
            <i class="fas fa-bookmark" style="color: #f59e0b;"></i>
            <span>Saved to favorites</span>
        </div>
        <article class="post-card" id="favorite-${post.post_id}" style="opacity: 0.95; position: relative;">
            <div class="remove-favorite-link" onclick="removeFromFavorites(${post.post_id})" 
                 onmouseover="this.style.color='#ef4444'; this.style.background='rgba(239, 68, 68, 0.1)';" 
                 onmouseout="this.style.color='var(--text-secondary)'; this.style.background='transparent';"
                 style="position: absolute; top: 1rem; right: 1rem; color: var(--text-secondary); font-size: 0.875rem; cursor: pointer; z-index: 10; padding: 0.25rem 0.5rem; border-radius: 4px; transition: all 0.2s ease;">
                <i class="fas fa-times"></i> Remove
            </div>
            <header class="post-top">
                <div class="row-left">
                    <div class="avatar">
                        ${post.avatar ? `<img src="${post.avatar}" alt="avatar">` : '<i class="fa fa-user"></i>'}
                    </div>
                    <div class="user-meta">
                        <a href="/users/view/${post.user_id}" class="username" style="text-decoration: none; color: inherit;">${post.username || 'Unknown'}</a>
                        <div class="time">${post.created_at_formatted || post.created_at}</div>
                        ${post.city || post.country ? `
                        <div class="location">
                            <i class="fa fa-map-marker-alt"></i>
                            ${[post.city, post.country].filter(Boolean).join(', ')}
                        </div>` : ''}
                    </div>
                </div>
            </header>
            <div class="post-body">
                ${post.category ? `<div class="post-category">${post.category}</div>` : ''}
                <div class="post-content">${post.content || ''}</div>
            </div>
            <footer style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--border); color: var(--text-secondary); font-size: 0.9rem;">
                <a href="/users/user-page?post_id=${post.post_id}" style="color: var(--accent); text-decoration: none;">View full post →</a>
            </footer>
        </article>
    `;
}

// Remove from Favorites
function removeFromFavorites(postId) {
    if(!confirm('Remove this post from favorites?')) return;
    
    let bookmarks = JSON.parse(localStorage.getItem('bookmarks') || '[]');
    bookmarks = bookmarks.filter(id => id !== postId);
    localStorage.setItem('bookmarks', JSON.stringify(bookmarks));
    
    // Remove from display
    const postCard = document.getElementById('favorite-' + postId);
    if(postCard) {
        postCard.style.transition = 'all 0.3s ease';
        postCard.style.opacity = '0';
        postCard.style.transform = 'scale(0.95)';
        
        setTimeout(() => {
            postCard.remove();
            // Reload favorites to update count and empty state
            loadFavorites();
        }, 300);
    }
}

// Logout with custom modal
function showLogoutModal(event) {
    event.preventDefault();
    showConfirmModal('Logout', 'Are you sure you want to logout?', function() {
        window.location.href = '/auth/logout';
    });
}
</script>

<?php include __DIR__ . '/../components/ConfirmModal.php'; ?>

</body>
</html>
