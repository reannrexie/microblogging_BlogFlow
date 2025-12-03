<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

/**
 * Model: UsersModel
 * 
 * Automatically generated via CLI.
 */
class UsersModel extends Model {
    protected $table = 'users';
    protected $primary_key = 'id';

       public function page($q = '', $records_per_page = null, $page = null) {
 
            if (is_null($page)) {
                return $this->db->table('users')->get_all();
            } else {
                $query = $this->db->table('users');

                // Build LIKE conditions
                $query->like('id', '%'.$q.'%')
                    ->or_like('username', '%'.$q.'%')
                    ->or_like('email', '%'.$q.'%')
                    ->or_like('role', '%'.$q.'%');
                    
                // Clone before pagination
                $countQuery = clone $query;

                $data['total_rows'] = $countQuery->select_count('*', 'count')
                                                ->get()['count'];

                $data['records'] = $query->pagination($records_per_page, $page)
                                        ->get_all();

                return $data;
            }
        }
        
         public function get_user_by_id($id)
    {
        return $this->db->table($this->table)
                        ->where('id', $id)
                        ->get();
    }

    public function get_user_by_username($username)
    {
        return $this->db->table($this->table)
                        ->where('username', $username)
                        ->get();
    }

    public function update($user_id, $data) {
        return $this->db->table($this->table)
                        ->where('id', $user_id)
                        ->update($data);
    }

    public function update_password($user_id, $new_password) {
    return $this->db->table($this->table)
                    ->where('id', $user_id)
                    ->update([
                        'password' => password_hash($new_password, PASSWORD_BCRYPT)
                    ]);
    }


    public function get_all_users()
    {
        return $this->db->table($this->table)->get_all();
    }

    public function get_logged_in_user()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (isset($_SESSION['user']['id'])) {
            return $this->get_user_by_id($_SESSION['user']['id']);
        }

        return null;
    }

    public function is_username_unique($username, $exclude_id = null)
    {
        if ($exclude_id !== null) {
            // Use raw SQL to avoid syntax issues
            $sql = "SELECT * FROM users WHERE username = ? AND id != ?";
            $stmt = $this->db->raw($sql, [$username, $exclude_id]);
            $result = $stmt->fetch();
        } else {
            $result = $this->db->table($this->table)->where('username', $username)->get();
        }
        
        // In LavaLust, get() returns false when no record is found, or an array when found
        // We return true if no record exists (username is unique)
        // We return false if a record exists (username already taken)
        return ($result === false);
    }

    public function get_all_posts($current_user_id = null)
{
    // Use raw query to handle shadow ban filtering with OR condition
    if ($current_user_id) {
        $sql = "SELECT posts.*, users.username, users.email, users.role, users.is_verifiedd, users.is_shadow_banned 
                FROM posts 
                JOIN users ON users.id = posts.user_id 
                WHERE (users.is_shadow_banned = 0 OR posts.user_id = ?) 
                ORDER BY posts.created_at DESC";
        $result = $this->db->raw($sql, [$current_user_id]);
        // Convert result to array if it's not already
        $posts = is_array($result) ? $result : iterator_to_array($result);
    } else {
        $posts = $this->db->table('posts')
                         ->select('posts.*, users.username, users.email, users.role, users.is_verifiedd, users.is_shadow_banned')
                         ->join('users', 'users.id = posts.user_id')
                         ->where('users.is_shadow_banned', 0)
                         ->order_by('posts.created_at', 'DESC')
                         ->get_all();
    }

    // Format dates for all posts
    if (is_array($posts) && !empty($posts)) {
        foreach ($posts as $key => $post) {
            // Ensure created_at is treated as string for proper formatting
            if (isset($post['created_at'])) {
                $posts[$key]['created_at_formatted'] = format_manila_datetime($post['created_at']);
            }
        }
    }

    return $posts;
}

    public function get_posts_by_user($user_id)
{
    $posts = $this->db->table('posts')
                     ->select('posts.*, users.username, users.email, users.role, users.is_verifiedd, users.is_shadow_banned')
                     ->join('users', 'users.id = posts.user_id')
                     ->where('posts.user_id', $user_id)
                     ->order_by('posts.created_at', 'DESC')
                     ->get_all();

    // Format dates for all posts
    if (is_array($posts)) {
        foreach ($posts as &$post) {
            // Ensure created_at is treated as string for proper formatting
            if (isset($post['created_at'])) {
                $post['created_at_formatted'] = format_manila_datetime($post['created_at']);
            }
        }
        unset($post); // Break reference
    }

    return $posts;
}

    public function get_posts_by_category($category)
{
    return $this->db->table('posts')
                    ->join('users', 'users.id = posts.user_id')
                    ->where('posts.category', $category)
                    ->order_by('posts.created_at', 'DESC')
                    ->get_all();
}


    public function add_post($data)
    {
        return $this->db->table('posts')->insert($data);
    }

    public function get_post_by_id($id)
{
    $post = $this->db->table('posts')
                    ->join('users', 'users.id = posts.user_id')
                    ->where('post_id', $id)
                    ->get();
    
    if ($post) {
        // Format the date using the helper function
        $post['created_at_formatted'] = format_manila_datetime($post['created_at']);
    }
    
    return $post;
}

    public function update_post($id, $data)
    {
        return $this->db->table('posts')
                        ->where('post_id', $id)
                        ->update($data);
    }

    public function delete_post($id)
    {
        return $this->db->table('posts')
                        ->where('post_id', $id)
                        ->delete();
    }

 
        // ✅ Check if an email already exists
public function is_email_exists($email)
{
    $result = $this->db->table($this->table)
                      ->where('email', $email)
                      ->get();

    // In LavaLust, get() returns false when no record is found, or an array when found
    // We return true if record exists (email is taken), false if not (email is available)
    return ($result !== false);
}



    // ✅ Get user details by email
    public function get_user_by_email($email)
    {
        return $this->db->table($this->table)
                        ->where('email', $email)
                        ->get();
    }

    // ✅ Mark user as verified and clear the code
    public function verify_email($email)
    {
        return $this->db->table($this->table)
                        ->where('email', $email)
                        ->update([
                            'is_verified' => 1,
                            'verification_code' => null
                        ]);
    }

    // ========== LIKES METHODS ==========
    public function like_post($post_id, $user_id)
    {
        // Check if already liked
        $existing = $this->db->table('likes')
                            ->where('post_id', $post_id)
                            ->where('user_id', $user_id)
                            ->get();
        
        if ($existing) {
            // Unlike - remove the like
            return $this->db->table('likes')
                            ->where('post_id', $post_id)
                            ->where('user_id', $user_id)
                            ->delete();
        } else {
            // Like - add the like
            return $this->db->table('likes')->insert([
                'post_id' => $post_id,
                'user_id' => $user_id,
                'created_at' => current_manila_datetime()
            ]);
        }
    }

    public function is_post_liked($post_id, $user_id)
    {
        $like = $this->db->table('likes')
                        ->where('post_id', $post_id)
                        ->where('user_id', $user_id)
                        ->get();
        return $like !== false;
    }

    public function get_like_count($post_id)
    {
        $result = $this->db->raw("SELECT COUNT(*) as count FROM likes WHERE post_id = ?", [$post_id]);
        $row = $result->fetch();
        return $row ? (int)$row['count'] : 0;
    }

    
    // ========== COMMENTS METHODS ==========
    public function add_comment($data)
    {
        return $this->db->table('comments')->insert($data);
    }

    public function get_comments_by_post($post_id)
    {
        return $this->db->table('comments')
                        ->select('comments.*, users.username, users.email, UNIX_TIMESTAMP(comments.created_at) as created_at')
                        ->join('users', 'users.id = comments.user_id')
                        ->where('comments.post_id', $post_id)
                        ->order_by('comments.created_at', 'ASC')
                        ->get_all();
    }

    public function get_comment_by_id($comment_id)
    {
        return $this->db->table('comments')
                        ->join('users', 'users.id = comments.user_id')
                        ->where('comments.comment_id', $comment_id)
                        ->get();
    }

    public function delete_comment($comment_id)
    {
        return $this->db->table('comments')
                        ->where('comment_id', $comment_id)
                        ->delete();
    }

    // ========== REPLIES METHODS ==========
    public function add_reply($data)
    {
        return $this->db->table('replies')->insert($data);
    }

    public function get_replies_by_comment($comment_id)
    {
        return $this->db->table('replies')
                        ->select('replies.*, users.username, users.email, UNIX_TIMESTAMP(replies.created_at) as created_at')
                        ->join('users', 'users.id = replies.user_id')
                        ->where('replies.comment_id', $comment_id)
                        ->order_by('replies.created_at', 'ASC')
                        ->get_all();
    }

    public function delete_reply($reply_id)
    {
        return $this->db->table('replies')
                        ->where('reply_id', $reply_id)
                        ->delete();
    }

    // ========== NOTIFICATIONS METHODS ==========
    public function create_notification($data)
    {
        // Ensure nullable fields are handled
        if (!isset($data['comment_id'])) {
            $data['comment_id'] = null;
        }
        if (!isset($data['reply_id'])) {
            $data['reply_id'] = null;
        }
        if (!isset($data['post_id'])) {
            $data['post_id'] = null;
        }
        
        return $this->db->table('notifications')->insert($data);
    }

public function get_notifications($user_id, $limit = 20)
{
    return $this->db->table('notifications')
                   ->select('notifications.*, users.username as actor_username')
                   ->join('users', 'users.id = notifications.actor_id')
                   ->where('notifications.user_id', $user_id)
                   ->order_by('notifications.created_at', 'DESC')
                   ->limit($limit)
                   ->get_all();
}
    public function get_unread_notifications_count($user_id)
    {
        $result = $this->db->raw("SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0", [$user_id]);
        $row = $result->fetch();
        return $row ? (int)$row['count'] : 0;
    }

    public function mark_notification_as_read($notification_id)
    {
        return $this->db->table('notifications')
                        ->where('notification_id', $notification_id)
                        ->update(['is_read' => 1]);
    }

    public function mark_all_notifications_as_read($user_id)
    {
        return $this->db->table('notifications')
                        ->where('user_id', $user_id)
                        ->update(['is_read' => 1]);
    }

    public function get_notification_by_id($notification_id)
    {
        return $this->db->table('notifications')
                        ->where('notification_id', $notification_id)
                        ->get();
    }

    public function get_total_notifications_count($user_id)
    {
        $result = $this->db->raw("SELECT COUNT(*) as count FROM notifications WHERE user_id = ?", [$user_id]);
        $row = $result->fetch();
        return $row ? (int)$row['count'] : 0;
    }

    public function get_unread_notifications($user_id, $limit = 20)
    {
        return $this->db->table('notifications')
                       ->select('notifications.*, users.username as actor_username')
                       ->join('users', 'users.id = notifications.actor_id')
                       ->where('notifications.user_id', $user_id)
                       ->where('notifications.is_read', 0)
                       ->order_by('notifications.created_at', 'DESC')
                       ->limit($limit)
                       ->get_all();
    }

    // ========== REPORTS METHODS ==========
    public function create_report($data) {
        return $this->db->table('reports')->insert($data);
    }

    public function get_pending_reports() {
        return $this->db->table('reports')
                       ->select('reports.*, posts.content, posts.media_path, users.username as reporter_username, post_users.username as poster_username')
                       ->join('posts', 'posts.post_id = reports.post_id')
                       ->join('users', 'users.id = reports.reporter_id')
                       ->join('users as post_users', 'post_users.id = posts.user_id')
                       ->where('reports.status', 'pending')
                       ->order_by('reports.created_at', 'DESC')
                       ->get_all();
    }

    public function update_report($report_id, $data) {
        return $this->db->table('reports')
                       ->where('report_id', $report_id)
                       ->update($data);
    }

    public function get_report_by_id($report_id) {
        return $this->db->table('reports')
                       ->select('reports.*, posts.content, posts.media_path, users.username as reporter_username, post_users.username as poster_username, post_users.id as poster_id')
                       ->join('posts', 'posts.post_id = reports.post_id')
                       ->join('users', 'users.id = reports.reporter_id')
                       ->join('users as post_users', 'post_users.id = posts.user_id')
                       ->where('reports.report_id', $report_id)
                       ->get();
    }

    // ========== BANNED HASHTAGS METHODS ==========
    public function add_banned_hashtag($hashtag, $banned_by, $reason = null) {
        return $this->db->table('banned_hashtags')->insert([
            'hashtag' => strtolower(trim($hashtag)),
            'banned_by' => $banned_by,
            'reason' => $reason
        ]);
    }

    public function get_banned_hashtags() {
        return $this->db->table('banned_hashtags')
                       ->select('banned_hashtags.*, users.username as banned_by_username')
                       ->join('users', 'users.id = banned_hashtags.banned_by')
                       ->order_by('banned_hashtags.created_at', 'DESC')
                       ->get_all();
    }

    public function delete_banned_hashtag($id) {
        return $this->db->table('banned_hashtags')
                       ->where('id', $id)
                       ->delete();
    }

    public function is_hashtag_banned($hashtag) {
        $result = $this->db->table('banned_hashtags')
                          ->where('hashtag', strtolower(trim($hashtag)))
                          ->get();
        return !empty($result);
    }

    // User Management Methods
    public function ban_user($user_id, $ban_type, $reason, $expires_at = null) {
        $data = [
            'role' => 'banned',
            'ban_type' => $ban_type,
            'ban_reason' => $reason,
            'ban_expires_at' => $expires_at
        ];
        return $this->db->table('users')
                       ->where('id', $user_id)
                       ->update($data);
    }

    public function unban_user($user_id) {
        $data = [
            'role' => 'user',
            'ban_type' => null,
            'ban_reason' => null,
            'ban_expires_at' => null
        ];
        return $this->db->table('users')
                       ->where('id', $user_id)
                       ->update($data);
    }

    public function shadow_ban_user($user_id, $status) {
        return $this->db->table('users')
                       ->where('id', $user_id)
                       ->update(['is_shadow_banned' => $status ? 1 : 0]);
    }

    public function verify_user($user_id, $status) {
        return $this->db->table('users')
                       ->where('id', $user_id)
                       ->update(['is_verifiedd' => $status ? 1 : 0]);
    }

    public function is_user_banned($user_id) {
        $user = $this->db->table('users')
                        ->where('id', $user_id)
                        ->get();
        
        if (!$user || $user['role'] !== 'banned') {
            return false;
        }

        // Check if temporary ban has expired
        if ($user['ban_type'] === 'temporary' && $user['ban_expires_at']) {
            if (strtotime($user['ban_expires_at']) < time()) {
                $this->unban_user($user_id);
                return false;
            }
        }

        return true;
    }

    // Content Filter Methods
    public function get_filter_keywords($category = null, $active_only = true) {
        $query = $this->db->table('filter_keywords');
        
        if ($category) {
            $query->where('category', $category);
        }
        
        if ($active_only) {
            $query->where('is_active', 1);
        }
        
        return $query->get_all();
    }

    public function check_content($content) {
        $content_lower = strtolower($content);
        $flags = [];
        
        // Get all active keywords
        $keywords = $this->get_filter_keywords();
        
        foreach ($keywords as $kw) {
            $keyword_lower = strtolower($kw['keyword']);
            
            if (strpos($content_lower, $keyword_lower) !== false) {
                $flags[] = [
                    'category' => $kw['category'],
                    'keyword' => $kw['keyword'],
                    'severity' => $kw['severity']
                ];
            }
        }
        
        return $flags;
    }

    public function flag_content($post_id, $user_id, $flag_type, $matched_keywords) {
        $data = [
            'post_id' => $post_id,
            'user_id' => $user_id,
            'flag_type' => $flag_type,
            'matched_keywords' => $matched_keywords,
            'status' => 'pending'
        ];
        
        return $this->db->table('flagged_content')->insert($data);
    }

    public function get_flagged_content($status = 'pending') {
        $sql = "SELECT flagged_content.*, posts.content, posts.created_at as post_created_at, users.username 
                FROM flagged_content 
                LEFT JOIN posts ON posts.post_id = flagged_content.post_id 
                JOIN users ON users.id = flagged_content.user_id 
                WHERE flagged_content.status = ? 
                ORDER BY flagged_content.created_at DESC";
        
        $result = $this->db->raw($sql, [$status]);
        return is_array($result) ? $result : iterator_to_array($result);
    }

    public function update_flag_status($flag_id, $status, $admin_id) {
        $data = [
            'status' => $status,
            'reviewed_by' => $admin_id,
            'reviewed_at' => date('Y-m-d H:i:s')
        ];
        
        return $this->db->table('flagged_content')
                       ->where('flag_id', $flag_id)
                       ->update($data);
    }

    public function add_filter_keyword($keyword, $category, $severity = 'medium') {
        $data = [
            'keyword' => $keyword,
            'category' => $category,
            'severity' => $severity,
            'is_active' => 1
        ];
        
        return $this->db->table('filter_keywords')->insert($data);
    }

    public function delete_filter_keyword($keyword_id) {
        return $this->db->table('filter_keywords')
                       ->where('keyword_id', $keyword_id)
                       ->delete();
    }

    public function toggle_keyword_status($keyword_id, $status) {
        return $this->db->table('filter_keywords')
                       ->where('keyword_id', $keyword_id)
                       ->update(['is_active' => $status ? 1 : 0]);
    }

    // Announcement Methods
    public function create_announcement($data) {
        return $this->db->table('announcements')->insert($data);
    }

    public function get_active_announcements() {
        $sql = "SELECT announcements.*, users.username as admin_username 
                FROM announcements 
                JOIN users ON users.id = announcements.admin_id 
                WHERE announcements.is_active = 1 
                AND (announcements.expires_at IS NULL OR announcements.expires_at > NOW())
                ORDER BY announcements.priority DESC, announcements.created_at DESC";
        $result = $this->db->raw($sql, []);
        return is_array($result) ? $result : iterator_to_array($result);
    }

    public function get_all_announcements() {
        $sql = "SELECT announcements.*, users.username as admin_username 
                FROM announcements 
                JOIN users ON users.id = announcements.admin_id 
                ORDER BY announcements.created_at DESC";
        $result = $this->db->raw($sql, []);
        return is_array($result) ? $result : iterator_to_array($result);
    }

    public function get_unviewed_announcements($user_id) {
        $sql = "SELECT announcements.*, users.username as admin_username 
                FROM announcements 
                JOIN users ON users.id = announcements.admin_id 
                LEFT JOIN announcement_views ON announcement_views.announcement_id = announcements.announcement_id 
                    AND announcement_views.user_id = ?
                WHERE announcements.is_active = 1 
                AND (announcements.expires_at IS NULL OR announcements.expires_at > NOW())
                AND announcement_views.id IS NULL
                ORDER BY announcements.priority DESC, announcements.created_at DESC";
        $result = $this->db->raw($sql, [$user_id]);
        return is_array($result) ? $result : iterator_to_array($result);
    }

    public function mark_announcement_viewed($announcement_id, $user_id) {
        $data = [
            'announcement_id' => $announcement_id,
            'user_id' => $user_id
        ];
        return $this->db->table('announcement_views')->insert($data);
    }

    public function update_announcement($announcement_id, $data) {
        return $this->db->table('announcements')
                       ->where('id', $announcement_id)
                       ->update($data);
    }

    public function delete_announcement($announcement_id) {
        return $this->db->table('announcements')
                       ->where('id', $announcement_id)
                       ->delete();
    }

    public function send_mass_notification($message, $type = 'announcement') {
        // Get all users except banned
        $users = $this->db->table('users')
                         ->where('role !=', 'banned')
                         ->get_all();
        
        $success_count = 0;
        foreach ($users as $user) {
            $notification_data = [
                'user_id' => $user['id'],
                'actor_id' => null,
                'post_id' => null,
                'comment_id' => null,
                'type' => $type,
                'message' => $message,
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            if ($this->create_notification($notification_data)) {
                $success_count++;
            }
        }
        
        return $success_count;
    }

    // Repost Methods
    public function toggle_repost($user_id, $post_id) {
        // Check if already reposted
        $existing = $this->db->table('reposts')
                            ->where('user_id', $user_id)
                            ->where('post_id', $post_id)
                            ->get();
        
        if ($existing) {
            // Remove repost
            $this->db->table('reposts')
                    ->where('user_id', $user_id)
                    ->where('post_id', $post_id)
                    ->delete();
            return ['success' => true, 'action' => 'removed'];
        } else {
            // Add repost
            $result = $this->db->table('reposts')->insert([
                'user_id' => $user_id,
                'post_id' => $post_id,
                'created_at' => date('Y-m-d H:i:s')
            ]);
            return ['success' => $result, 'action' => 'added'];
        }
    }

    public function get_repost_count($post_id) {
        $result = $this->db->table('reposts')
                          ->select_count('*', 'count')
                          ->where('post_id', $post_id)
                          ->get();
        return $result ? (int)$result['count'] : 0;
    }

    public function is_reposted($post_id, $user_id) {
        $result = $this->db->table('reposts')
                          ->where('user_id', $user_id)
                          ->where('post_id', $post_id)
                          ->get();
        return !empty($result);
    }

    public function get_reposted_posts_by_user($user_id) {
        $sql = "SELECT posts.*, users.username, users.email, users.role, users.is_verifiedd, reposts.created_at as reposted_at
                FROM reposts
                JOIN posts ON posts.post_id = reposts.post_id
                JOIN users ON users.id = posts.user_id
                WHERE reposts.user_id = ?
                ORDER BY reposts.created_at DESC";
        
        $result = $this->db->raw($sql, [$user_id]);
        return is_array($result) ? $result : iterator_to_array($result);
    }

}
