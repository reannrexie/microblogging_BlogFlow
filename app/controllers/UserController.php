<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

/**
 * Controller: UserController
 * 
 * Automatically generated via CLI.
 */


class UserController extends Controller {
public function __construct()
{
    parent::__construct();
    // Load the datetime helper for Manila timezone formatting
    require_once __DIR__ . '/../helpers/datetime_helper.php';
    // Datetime helper is loaded via autoload.php
    require_once __DIR__ . '/../helpers/location.php';

    // Load user data and notifications if user is logged in
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (isset($_SESSION['user'])) {
        $this->call->model('UsersModel');
        $user_id = $_SESSION['user']['id'];
        
        // Get unread notifications count
        $unread_count = $this->UsersModel->get_unread_notifications_count($user_id);

        // Get total notifications count
        $total_notifications_count = $this->UsersModel->get_total_notifications_count($user_id);

        // Get recent unread notifications (e.g., last 5)
        $notifications = $this->UsersModel->get_unread_notifications($user_id, 5);

        // Make these available to all views using the session
        $_SESSION['unread_count'] = $unread_count;
        $_SESSION['total_notifications_count'] = $total_notifications_count;
        $_SESSION['notifications'] = $notifications;
        $_SESSION['logged_in_user'] = $_SESSION['user'];
    }
}
    // inside UserController class
protected $allowedFonts = [
    'Roboto', 
    'Poppins', 
    'Lora', 
    'Montserrat', 
    'Playfair Display', 
    'Open Sans'
];


    /**
     * Ensure PHP session is available before accessing $_SESSION.
     */
    private function ensureSession()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Helper for standard JSON responses.
     */
    private function jsonResponse($success, $message = '', $extra = [], $status = 200)
    {
        header('Content-Type: application/json');
        http_response_code($status);
        echo json_encode(array_merge([
            'success' => $success,
            'message' => $message
        ], $extra));
    }


    /**
     * Ensure that the current session belongs to an authenticated admin.
     */
    private function requireAdmin()
    {
        $this->ensureSession();

        if (!isset($_SESSION['user'])) {
            $this->jsonResponse(false, 'Not logged in', [], 401);
            exit;
        }

        if (($_SESSION['user']['role'] ?? '') !== 'admin') {
            $this->jsonResponse(false, 'Forbidden', [], 403);
            exit;
        }

        return $_SESSION['user'];
    }

    /**
     * Attempt to verify a code for the pending email address.
     */
    private function attemptVerification($code, $email)
    {
        $this->call->model('UsersModel');
        $this->ensureSession();

        if (!$email) {
            return [
                'success' => false,
                'message' => 'Your verification session expired. Please register again.'
            ];
        }

        $user = $this->UsersModel->get_user_by_email($email);

        if (!$user) {
            unset($_SESSION['pending_email']);
            return [
                'success' => false,
                'message' => 'Account not found. Please register again.'
            ];
        }

        if ($user['verification_code'] == $code) {
            $this->UsersModel->verify_email($email);
            unset($_SESSION['pending_email']);
            $_SESSION['success_message'] = '✅ Email verified successfully! You can now log in.';

            return [
                'success' => true,
                'message' => 'Email verified successfully!'
            ];
        }

        return [
            'success' => false,
            'message' => '❌ Invalid verification code. Please try again.'
        ];
    }

    public function index()
    {
         $this->call->model('UsersModel');

         // Check if user is logged in
         if (!isset($_SESSION['user'])) {
             redirect('/auth/login');
             exit;
         }

         // Get logged-in user info
         $logged_in_user = $_SESSION['user']; 
         $data['logged_in_user'] = $logged_in_user;

         // Redirect regular users to user page
         if ($logged_in_user['role'] !== 'admin') {
             redirect('/users/user-page');
             exit;
         }


        $page = 1;
        if(isset($_GET['page']) && ! empty($_GET['page'])) {
            $page = $this->io->get('page');
        }

        $q = '';
        if(isset($_GET['q']) && ! empty($_GET['q'])) {
            $q = trim($this->io->get('q'));
        }

        $records_per_page = 5;

        $user = $this->UsersModel->page($q, $records_per_page, $page);
        $data['users'] = $user['records'];
        $total_rows = $user['total_rows'];

        $this->pagination->set_options([
            'first_link'     => '⏮ First',
            'last_link'      => 'Last ⏭',
            'next_link'      => 'Next →',
            'prev_link'      => '← Prev',
            'page_delimiter' => '&page='
        ]);
        $this->pagination->set_theme('custom');
        $this->pagination->set_custom_classes([

        'nav'    => 'flex justify-center mt-6',
         'ul'     => 'flex space-x-2',
         'li'     => 'list-none',
         'a'      => 'px-3 py-1 border border-gray-300 rounded-lg text-gray-700 bg-white hover:bg-blue-500 hover:text-white transition',
        'active' => 'bg-blue-600 text-white font-bold border-blue-600'

        ] );


        $this->pagination->initialize($total_rows, $records_per_page, $page, 'users?q='.$q);
        $data['page'] = $this->pagination->paginate();
        $this->call->view('users/index', $data);
    }
   
   public function register()
{
    $this->call->model('UsersModel'); 
    $this->call->library('session');

    if ($this->io->method() === 'post') {
        // --- POST: handle registration ---
        $username = trim($this->io->post('username'));
        $email = trim($this->io->post('email'));
        $password = password_hash($this->io->post('password'), PASSWORD_BCRYPT);
        $role = trim($_POST['role'] ?? 'user');

        // Check username/email uniqueness
        if (!$this->UsersModel->is_username_unique($username)) {
            $_SESSION['register_error'] = 'Username already exists.';
            header('Location: /auth/register');
            exit;
        }

        if ($this->UsersModel->is_email_exists($email)) {
            $_SESSION['register_error'] = 'Email already registered.';
            header('Location: /auth/register');
            exit;
        }

        // Insert user
        $verification_code = rand(100000, 999999);
        $data = [
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'role' => $role,
            'verification_code' => $verification_code,
            'is_verified' => 0,
            'created_at' => current_manila_datetime()
        ];

        if ($this->UsersModel->insert($data)) {
            // Send verification email
            $this->call->library('email');

            $email_instance = null;
            if (isset($this->email) && is_object($this->email)) {
                $email_instance = $this->email;
            } else {
                $LAVA =& lava_instance();
                if (isset($LAVA->properties['email']) && is_object($LAVA->properties['email'])) {
                    $email_instance = $LAVA->properties['email'];
                }
            }

             if ($email_instance) {
                $email_instance->sender('rochelleuchi38@gmail.com', 'Blogflow');
                if ($email_instance->recipient($email)) {
                    $email_instance->subject('Verify your Blogflow account');
                    $htmlContent = "<h2>Hello " . htmlspecialchars($username) . ",</h2>";
                    $htmlContent .= "<p>Your verification code is:</p>";
                    $htmlContent .= "<h3 style='color:#014421;'>{$verification_code}</h3>";
                    $htmlContent .= "<p>Please enter this code to verify your account.</p>";
                    $email_instance->email_content($htmlContent, 'html');
                    $email_instance->send();
                }
            }

            // --- Set pending email for verification ---
            $_SESSION['pending_email'] = $email;
            $_SESSION['verify_notice'] = 'Registration successful! Please check your email.';

            header('Location: /auth/verify');
            exit;
        } else {
            $_SESSION['register_error'] = 'Registration failed. Try again.';
            header('Location: /auth/register');
            exit;
        }
    }

    // --- GET: show registration page ---
    $error = $_SESSION['register_error'] ?? '';
    
    // --- INCLUDE view first so $error can be displayed ---
    require_once __DIR__ . '/../views/pages/Register.php';

    // --- UNSET session after view is included ---
    unset($_SESSION['register_error']);
}


public function verify()
{
    $this->ensureSession();

    // Prevent direct access without pending email
    if (!isset($_SESSION['pending_email'])) {
        redirect('/auth/register');
        exit;
    }

    // Display verification form
    $this->call->view('/pages/Verify');
}

public function verify_code()
{
    $this->ensureSession();

    if ($this->io->method() == 'post') {
        $code = trim($this->io->post('code'));
        $email = $_SESSION['pending_email'] ?? null;

        $result = $this->attemptVerification($code, $email);

        if ($result['success']) {
            $_SESSION['verify_success'] = 'Email verified successfully!';
            unset($_SESSION['pending_email']);
            redirect('/');
        } else {
            $_SESSION['verify_error'] = $result['message'] ?? 'Invalid verification code.';
            $this->call->view('/pages/Verify');
        }
    } else {
        redirect('/auth/verify');
    }
}

public function resend_verification()
{
    $this->ensureSession();
    $this->call->model('UsersModel');

    $email = $_SESSION['pending_email'] ?? null;

    if (!$email) {
        $_SESSION['verify_error'] = 'No pending verification found. Please register again.';
        redirect('/auth/register');
        return;
    }

    $user = $this->UsersModel->get_user_by_email($email);

    if (!$user) {
        $_SESSION['verify_error'] = 'Account not found. Please register again.';
        unset($_SESSION['pending_email']);
        redirect('/auth/register');
        return;
    }

    if ($user['is_verified'] == 1) {
        $_SESSION['verify_success'] = 'Your account is already verified!';
        unset($_SESSION['pending_email']);
        redirect('/');
        return;
    }

    // Generate new verification code
    $verification_code = rand(100000, 999999);

    // Update user's verification code
    $this->UsersModel->db->table('users')
        ->where('email', $email)
        ->update(['verification_code' => $verification_code]);

    // Send verification email
    $this->call->library('email');

    $email_instance = null;
    if (isset($this->email) && is_object($this->email)) {
        $email_instance = $this->email;
    } else {
        $LAVA =& lava_instance();
        if (isset($LAVA->properties['email']) && is_object($LAVA->properties['email'])) {
            $email_instance = $LAVA->properties['email'];
        }
    }

    if ($email_instance) {
        $email_instance->sender('rochelleuchi38@gmail.com', 'Blogflow');
        if ($email_instance->recipient($email)) {
            $email_instance->subject('Verify your Blogflow account - Resent');
            $htmlContent = "<h2>Hello " . htmlspecialchars($user['username']) . ",</h2>";
            $htmlContent .= "<p>Your new verification code is:</p>";
            $htmlContent .= "<h3 style='color:#014421;'>{$verification_code}</h3>";
            $htmlContent .= "<p>Please enter this code to verify your account.</p>";
            $email_instance->email_content($htmlContent, 'html');
            $email_instance->send();
        }
    }

    $_SESSION['verify_notice'] = 'Verification code resent! Please check your email.';
    redirect('/auth/verify');
}

public function Login()
{
    $this->call->model('UsersModel');
    $this->call->library('auth');

    // If already logged in → redirect to user dashboard
    if (!empty($_SESSION['user'])) {
        redirect('/users/user-page');  // ← GO TO DASHBOARD
        return;
    }

    // POST: process Login
    if ($this->io->method() == 'post') {
        $username = $this->io->post('username');
        $password = $this->io->post('password');

        if (empty($username) || empty($password)) {
            $data['error'] = 'Username and password are required';
            $this->call->view('pages/Login', $data);
            return;
        }

        $user = $this->UsersModel->get_user_by_username($username)
             ?: $this->UsersModel->get_user_by_email($username);

        if (!$user) {
            $data['error'] = 'Account not found!';
            $this->call->view('pages/Login', $data);
            return;
        }

        if ($user['is_verified'] == 0) {
            $data['error'] = 'Your account is not verified yet. Please check your email.';
            $this->call->view('pages/Login', $data);
            return;
        }

        // Check if user is banned
        if ($user['role'] === 'banned') {
            $ban_message = 'Your account has been banned';
            if ($user['ban_type'] === 'temporary' && $user['ban_expires_at']) {
                // Check if ban expired
                if (strtotime($user['ban_expires_at']) < time()) {
                    // Ban expired, unban user
                    $this->UsersModel->unban_user($user['id']);
                } else {
                    $expires = date('F j, Y g:i A', strtotime($user['ban_expires_at']));
                    $ban_message .= " until $expires";
                    if ($user['ban_reason']) {
                        $ban_message .= ". Reason: " . $user['ban_reason'];
                    }
                    $data['error'] = $ban_message;
                    $this->call->view('pages/Login', $data);
                    return;
                }
            } else {
                // Permanent ban
                $ban_message = 'Your account has been permanently banned';
                if ($user['ban_reason']) {
                    $ban_message .= ". Reason: " . $user['ban_reason'];
                }
                $data['error'] = $ban_message;
                $this->call->view('pages/Login', $data);
                return;
            }
        }

        if (!password_verify($password, $user['password'])) {
            $data['error'] = 'Incorrect username or password!';
            $this->call->view('pages/Login', $data);
            return;
        }

        // Login successful
        $user_data = [
            'id'       => $user['id'],
            'username' => $user['username'],
            'email'    => $user['email'],
            'role'     => $user['role'],
            'logged_in'=> true
        ];

        $this->auth->Login($user['username'], $password);
        $_SESSION['user'] = $user_data;
        
        // Force session write before redirect
        session_write_close();
        session_start();

        redirect('/users/user-page');
        return;
    }

    // GET request → show Login page
    $this->call->view('pages/Login');
}

public function logout()
{
    $this->call->library('auth');

    // Destroy LavaLust session
    $this->auth->logout();

    // Destroy native PHP session
    if (isset($_SESSION['user'])) {
        unset($_SESSION['user']);
    }

    session_destroy();  // VERY IMPORTANT

    redirect('/');    // ← show Login page
}



public function user_page()
{
    // Redirect to Login if not logged in
    if (!isset($_SESSION['user'])) {
        redirect('/'); // or '/Login'
        return;
    }

    $this->call->model('UsersModel');

    $logged_in_user = $_SESSION['user'];
    $user_id = $logged_in_user['id'];

    // Get search query from GET parameter
    $searchQuery = trim($this->io->get('search') ?? '');

    // If post_id is specified (e.g., from notification), show all posts but highlight the specific post
    if (isset($_GET['post_id'])) {
        $target_post_id = $_GET['post_id'];
        $posts = $this->UsersModel->get_all_posts($user_id);
        $user_results = [];
    } elseif ($searchQuery !== '') {
        // Search for users by username or email (excluding banned users)
        $sql = "SELECT users.*, users.is_verifiedd FROM users 
                WHERE (username LIKE ? OR email LIKE ?) 
                AND role != 'banned'";
        $user_results = $this->UsersModel->db->raw($sql, [
            '%'.$searchQuery.'%',
            '%'.$searchQuery.'%'
        ]);
        $user_results = is_array($user_results) ? $user_results : iterator_to_array($user_results);

        // Filter posts by category OR author username
        $postsQuery = $this->UsersModel->db->table('posts')
            ->select('posts.*, users.username, users.email, users.role, users.is_verifiedd, users.is_shadow_banned')
            ->join('users', 'users.id = posts.user_id')
            ->like('posts.category', '%'.$searchQuery.'%')
            ->or_like('users.username', '%'.$searchQuery.'%')
            ->order_by('posts.created_at', 'DESC');

        $posts = $postsQuery->get_all();
    } else {
        // No search, get all posts for display
        $posts = $this->UsersModel->get_all_posts($user_id);
        $user_results = [];
    }

    // Get user's own posts for analytics
    $user_posts = $this->UsersModel->get_posts_by_user($user_id);

    // Add likes, comments, replies, and reposts info to global posts for display
    if (!empty($posts) && is_array($posts)) {
        foreach ($posts as $key => $post) {
            $posts[$key]['is_liked'] = $this->UsersModel->is_post_liked($post['post_id'], $user_id);
            $posts[$key]['like_count'] = $this->UsersModel->get_like_count($post['post_id']);
            $posts[$key]['is_reposted'] = $this->UsersModel->is_reposted($post['post_id'], $user_id);
            $posts[$key]['repost_count'] = $this->UsersModel->get_repost_count($post['post_id']);
            $posts[$key]['comments'] = $this->UsersModel->get_comments_by_post($post['post_id']);

            if (!empty($posts[$key]['comments'])) {
                foreach ($posts[$key]['comments'] as $ckey => $comment) {
                    $posts[$key]['comments'][$ckey]['replies'] = $this->UsersModel->get_replies_by_comment($comment['comment_id']);
                }
            }
        }
    }

    // Add likes, comments, and replies info to user's own posts for analytics
    if (!empty($user_posts) && is_array($user_posts)) {
        foreach ($user_posts as $key => $post) {
            $user_posts[$key]['like_count'] = $this->UsersModel->get_like_count($post['post_id']);
            $user_posts[$key]['comments'] = $this->UsersModel->get_comments_by_post($post['post_id']);

            if (!empty($user_posts[$key]['comments'])) {
                foreach ($user_posts[$key]['comments'] as $ckey => $comment) {
                    $user_posts[$key]['comments'][$ckey]['replies'] = $this->UsersModel->get_replies_by_comment($comment['comment_id']);
                }
            }
        }
    }

    // Unread notifications count
    $unreadCount = $this->UsersModel->get_unread_notifications_count($user_id);

    // Determine analytics data source based on user role
    $analytics_data = ($logged_in_user['role'] === 'admin') ? $posts : $user_posts;

    // Analytics
    $totalPosts = count($analytics_data);
    $totalLikes = array_sum(array_column($analytics_data, 'like_count'));
    $totalComments = array_sum(array_map(fn($p) => count($p['comments'] ?? []), $analytics_data));
    $totalEngagements = $totalLikes + $totalComments;

    // Calculate media counts
    $totalMedia = 0;
    $images = 0;
    $videos = 0;
    foreach ($analytics_data as $post) {
        if (!empty($post['media_path'])) {
            $media = json_decode($post['media_path'], true);
            if (is_array($media)) {
                foreach ($media as $file) {
                    $totalMedia++;
                    if (strpos($file, 'images/') !== false) {
                        $images++;
                    } elseif (strpos($file, 'videos/') !== false) {
                        $videos++;
                    }
                }
            }
        }
    }

    $analytics = [
        'totalPosts' => $totalPosts,
        'totalLikes' => $totalLikes,
        'totalComments' => $totalComments,
        'totalEngagements' => $totalEngagements,
        'totalMedia' => $totalMedia,
        'images' => $images,
        'videos' => $videos,
        'lastPostDate' => $analytics_data[0]['created_at'] ?? 'No posts yet'
    ];

    // Top categories based on analytics data
    $categoryCounts = [];
    foreach ($analytics_data as $post) {
        if (!empty($post['category'])) {
            $categoryCounts[$post['category']] = ($categoryCounts[$post['category']] ?? 0) + 1;
        }
    }
    arsort($categoryCounts);
    $topCategories = array_slice($categoryCounts, 0, 4, true);
    $topCategories = array_map(fn($name, $count) => ['name' => $name, 'count' => $count], array_keys($topCategories), $topCategories);

    // Render view
    $this->call->view('pages/UserPage', [
        'user' => $logged_in_user,
        'posts' => $posts,
        'analytics' => $analytics,
        'topCategories' => $topCategories,
        'unreadCount' => $unreadCount,
        'searchQuery' => $searchQuery,
        'user_results' => $user_results
    ]);
}



public function post_page()
    {
        // This endpoint is no longer needed - Vue handles post creation
        // Return JSON for backward compatibility
        header('Content-Type: application/json');
        
        if (!isset($_SESSION['user'])) {
            echo json_encode(['success' => false, 'message' => 'Not logged in']);
            return;
        }

        echo json_encode([
            'success' => true,
            'message' => 'Use /post/create route in Vue frontend'
        ]);
}

    
public function create_post() 
{
    // Load model
    $this->call->model('UsersModel');

    // Require Login
    if (!isset($_SESSION['user'])) {
        $_SESSION['error_message'] = 'You must be logged in.';
        redirect('/');
        return;
    }

    // --- SHOW VIEW FOR GET REQUEST ---
    if ($this->io->method() === 'get') {
        $error = $_SESSION['error_message'] ?? null;
        $success = $_SESSION['success_message'] ?? null;

        unset($_SESSION['error_message'], $_SESSION['success_message']);

        return $this->call->view('pages/CreatePost', [
            'error' => $error,
            'success' => $success,
            'user' => $_SESSION['user'],
            'unreadCount' => $this->UsersModel->get_unread_notifications_count($_SESSION['user']['id']),
            'notifications' => $this->UsersModel->get_notifications($_SESSION['user']['id'], 5) // Get last 5 notifications
        ]);
    }

    // --- HANDLE POST REQUEST ---
    if ($this->io->method() === 'post') {
        $user_id = $_SESSION['user']['id'];
        $category = $this->io->post('category') ?? null;
        $font_family = $this->io->post('font_family') ?? null;

        // Validate font
        if ($font_family && !in_array($font_family, $this->allowedFonts)) {
            $font_family = null;
        }

        if (!$category) {
            $_SESSION['error_message'] = 'Please select a category before posting.';
            redirect('/posts/create');
            return;
        }

        $content = $this->io->post('content') ?? '';

        $media_paths = [];

        /* ---------------------------------------------------------
           MEDIA UPLOAD — SECURE & ROBUST
        ----------------------------------------------------------*/
        if (!empty($_FILES['media']['name'][0])) {
            $files = $_FILES['media'];
            $is_multiple = is_array($files['name']);
            $file_count = $is_multiple ? count($files['name']) : 1;

            if ($file_count > 5) {
                $_SESSION['error_message'] = 'Maximum 5 files allowed per post.';
                redirect('/posts/create');
                return;
            }

            $allowed_images = ['jpg','jpeg','png','gif','webp','jfif','bmp'];
            $allowed_videos = ['mp4','webm','ogg','mov','avi','mkv','flv'];
            $allowed_types = array_merge($allowed_images, $allowed_videos);

            for ($i = 0; $i < $file_count; $i++) {
                $file_name  = $is_multiple ? $files['name'][$i] : $files['name'];
                $file_tmp   = $is_multiple ? $files['tmp_name'][$i] : $files['tmp_name'];
                $file_size  = $is_multiple ? $files['size'][$i] : $files['size'];
                $file_error = $is_multiple ? $files['error'][$i] : $files['error'];

                // Skip empty or errored files
                if ($file_error !== UPLOAD_ERR_OK || empty($file_name) || $file_error === UPLOAD_ERR_NO_FILE) {
                    continue;
                }

                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                if (!in_array($file_ext, $allowed_types)) {
                    continue;
                }

                if ($file_size > 500 * 1024 * 1024) {
                    continue;
                }

                // Define upload directory
                $upload_dir = in_array($file_ext, $allowed_images)
                    ? 'public/uploads/images/'
                    : 'public/uploads/videos/';

                // Create directory if not exists
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }

                // Generate unique filename
                $unique_name = time() . '_' . uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file_name);
                $target_path = $upload_dir . $unique_name;

                // Move uploaded file
               // In the file upload section, modify the path handling:
if (move_uploaded_file($file_tmp, $target_path)) {
    // Store the full path including 'public/' in the database
    $media_paths[] = $target_path;  // Keep 'public/' in the stored path
} else {
    error_log("Failed to move uploaded file: $file_name to $target_path");
}
            }
        }

        // Change this validation:
$media_paths = array_values(array_filter($media_paths, function($path) {
    return !empty($path) && file_exists($path);  // Check if file actually exists
}));

        // Encode as clean JSON
        $media_path_json = json_encode($media_paths, JSON_UNESCAPED_SLASHES);

        // Validate JSON
        if (json_last_error() !== JSON_ERROR_NONE) {
            error_log('JSON encode error for media_path: ' . json_last_error_msg());
            $media_path_json = '[]';
        }

        // --- LOCATION ---
        $latitude = $this->io->post('latitude') ?? null;
        $longitude = $this->io->post('longitude') ?? null;
        $city = null;
        $country = null;

        if ($latitude && $longitude) {
            $locationData = reverse_geocode($latitude, $longitude);
            if (!empty($locationData['address'])) {
                $city = $locationData['address']['city']
                     ?? $locationData['address']['town']
                     ?? $locationData['address']['village']
                     ?? null;
                $country = $locationData['address']['country'] ?? null;
            }
        }

        // --- FINAL DATA FOR INSERT ---
        $data = [
            'user_id'     => $user_id,
            'category'    => $category,
            'content'     => $content,
            'media_path'  => $media_path_json,  // Clean, validated JSON
            'font_family' => $font_family,
            'latitude'    => $latitude,
            'longitude'   => $longitude,
            'city'        => $city,
            'country'     => $country,
            'created_at'  => current_manila_datetime()
        ];

        // Optional: Debug log the final data
        error_log("Inserting post with media_path: " . $data['media_path']);

        $insert_result = $this->UsersModel->add_post($data);

        if ($insert_result) {
            // Check content for inappropriate keywords after post is created
            $flags = $this->UsersModel->check_content($content);
            
            if (!empty($flags)) {
                // Group flags by category
                $categories = array_unique(array_column($flags, 'category'));
                $high_severity = false;
                
                foreach ($flags as $flag) {
                    if ($flag['severity'] === 'high') {
                        $high_severity = true;
                        break;
                    }
                }
                
                // Flag the content for each category detected
                foreach ($categories as $category) {
                    $matched = array_filter($flags, function($f) use ($category) {
                        return $f['category'] === $category;
                    });
                    $keywords_list = implode(', ', array_column($matched, 'keyword'));
                    
                    $this->UsersModel->flag_content(
                        $insert_result, 
                        $user_id, 
                        $category, 
                        $keywords_list
                    );
                }
                
                // If high severity, notify admins
                if ($high_severity) {
                    // Get all admins
                    $admins = $this->UsersModel->db->table('users')
                                                   ->where('role', 'admin')
                                                   ->get_all();
                    
                    foreach ($admins as $admin) {
                        $notification_data = [
                            'user_id' => $admin['id'],
                            'actor_id' => $user_id,
                            'post_id' => $insert_result,
                            'comment_id' => null,
                            'type' => 'content_flagged',
                            'message' => 'High-severity content flagged: ' . implode(', ', $categories)
                        ];
                        $this->UsersModel->create_notification($notification_data);
                    }
                }
            }
            
            redirect('/users/user-page');
            return;
        }

        $_SESSION['error_message'] = 'Something went wrong while saving your post.';
        redirect('/posts/create');
        return;
    }

    $_SESSION['error_message'] = 'Invalid request method.';
    redirect('/posts/create');
}

// Get hashtag suggestions via AJAX
public function suggest_hashtags() {
    header('Content-Type: application/json');
    
    if (!isset($_SESSION['user'])) {
        echo json_encode(['success' => false, 'message' => 'Not logged in']);
        return;
    }
    
    // Get content from POST request
    $content = $_POST['content'] ?? '';
    
    if (empty($content)) {
        echo json_encode(['success' => false, 'message' => 'No content provided']);
        return;
    }
    
    try {
        // Load hashtag suggestion library
        $this->call->library('HashtagSuggestion');
        
        // Get suggestions (max 8)
        $suggestions = $this->HashtagSuggestion->suggest($content, 8);
        
        echo json_encode([
            'success' => true,
            'hashtags' => $suggestions
        ]);
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to generate suggestions',
            'error' => $e->getMessage()
        ]);
    }
}

public function edit_post($id) 
{
    $this->call->model('UsersModel');

    // Require Login
    if (!isset($_SESSION['user'])) {
        $_SESSION['error_message'] = 'You must be logged in.';
        redirect('/');
        return;
    }

    $logged_in_user = $_SESSION['user'];

    // Get post
    $post = $this->UsersModel->get_post_by_id($id);
    if (!$post) {
        $_SESSION['error_message'] = 'Post not found.';
        redirect('/users/user-page');
        return;
    }

    // Check if this is a repost - reposts cannot be edited
    $is_repost = $this->UsersModel->is_reposted($id, $logged_in_user['id']);
    if ($is_repost) {
        $_SESSION['error_message'] = 'Reposted posts cannot be edited. You can only edit your original posts.';
        redirect('/users/user-page');
        return;
    }

    // Authorization
    if ($logged_in_user['role'] !== 'admin' && $post['user_id'] != $logged_in_user['id']) {
        $_SESSION['error_message'] = 'Unauthorized access.';
        redirect('/users/user-page');
        return;
    }

    // --- GET REQUEST: show edit form ---
    if ($this->io->method() === 'get') {
        $error = $_SESSION['error_message'] ?? null;
        $success = $_SESSION['success_message'] ?? null;
        unset($_SESSION['error_message'], $_SESSION['success_message']);

        return $this->call->view('pages/EditPost', [
            'post' => $post,
            'user' => $logged_in_user,
            'error' => $error,
            'success' => $success,
            'unreadCount' => $this->UsersModel->get_unread_notifications_count($logged_in_user['id']),
            'notifications' => $this->UsersModel->get_notifications($logged_in_user['id'], 5) // Get last 5 notifications
        ]);
    }

    // --- POST REQUEST: handle update ---
    if ($this->io->method() === 'post') {
        $category = $this->io->post('category') ?? null;
        $content = $this->io->post('content') ?? '';

        // Font validation
        $font_family = $this->io->post('font_family') ?? null;
        if ($font_family && !in_array($font_family, $this->allowedFonts)) {
            $font_family = null;
        }

        $removed_media = [];
if (isset($_POST['removed_media'])) {
    $removed_media = $_POST['removed_media'];
    if (!is_array($removed_media)) {
        $removed_media = [$removed_media];
    }
}


        // Load old media
        $old_media = [];
        if (!empty($post['media_path'])) {
            $decoded = json_decode($post['media_path'], true);
            $old_media = is_array($decoded) ? $decoded : [];
        }

if (!empty($removed_media)) {
    foreach ($removed_media as $file) {
        $full_path = $_SERVER['DOCUMENT_ROOT'] . '/' . ltrim($file, '/');
        if (file_exists($full_path)) @unlink($full_path);
    }

    $old_media = array_filter($old_media, fn($m) => !in_array($m, $removed_media));
    $old_media = array_values($old_media);
}



        // Handle new media upload
        $new_media_paths = [];
        if (!empty($_FILES['media']['name'][0])) {
            $files = $_FILES['media'];
            $is_multiple = is_array($files['name']);
            $file_count = $is_multiple ? count($files['name']) : 1;

            if (($file_count + count($old_media)) > 5) {
                $_SESSION['error_message'] = 'Maximum 5 files allowed per post.';
                redirect("/posts/edit/$id");
                return;
            }

            $allowed_images = ['jpg','jpeg','png','gif','webp','jfif','bmp'];
            $allowed_videos = ['mp4','webm','ogg','mov','avi','mkv','flv'];
            $allowed_types = array_merge($allowed_images, $allowed_videos);

            for ($i=0; $i<$file_count; $i++) {
                $file_name  = $is_multiple ? $files['name'][$i] : $files['name'];
                $file_tmp   = $is_multiple ? $files['tmp_name'][$i] : $files['tmp_name'];
                $file_size  = $is_multiple ? $files['size'][$i] : $files['size'];
                $file_error = $is_multiple ? $files['error'][$i] : $files['error'];

                if ($file_error !== UPLOAD_ERR_OK || empty($file_name)) continue;

                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                if (!in_array($file_ext, $allowed_types) || $file_size > 500 * 1024 * 1024) continue;

                $upload_dir = in_array($file_ext, $allowed_images) ? 'public/uploads/images/' : 'public/uploads/videos/';
                if (!file_exists($upload_dir)) mkdir($upload_dir, 0777, true);

                $unique_name = time() . '_' . uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($file_name));
                $target_path = $upload_dir . $unique_name;

                if (move_uploaded_file($file_tmp, $target_path)) {
                    $new_media_paths[] = $target_path;
                }
            }
        }

        // Merge old media and new uploads
        $all_media = array_values(array_merge($old_media, $new_media_paths));
        $media_path_json = !empty($all_media) ? json_encode($all_media, JSON_UNESCAPED_SLASHES) : null;

        // Update post
        $data = [
            'category' => $category,
            'content' => $content,
            'media_path' => $media_path_json,
            'font_family' => $font_family
        ];

        if ($this->UsersModel->update_post($id, $data)) {
            $_SESSION['success_message'] = 'Post updated successfully!';
            redirect('/users/user-page');
            return;
        }

        $_SESSION['error_message'] = 'Failed to update post.';
        redirect("/posts/edit/$id");
        return;
    }

    // Invalid request method
    $_SESSION['error_message'] = 'Invalid request method.';
    redirect('/users/user-page');
}

public function delete_post($id)
{
    $this->call->model('UsersModel');

    // Check if AJAX request
    $isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

    // Check if user is logged in
    if (!isset($_SESSION['user'])) {
        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Not logged in']);
            exit;
        } else {
            $_SESSION['error'] = 'Not logged in';
            header('Location: /users/user-page');
            exit;
        }
    }

    $logged_in_user = $_SESSION['user'];

    // Get post by ID
    $post = $this->UsersModel->get_post_by_id($id);
    if (!$post) {
        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Post not found']);
            exit;
        } else {
            $_SESSION['error'] = 'Post not found';
            header('Location: /users/user-page');
            exit;
        }
    }

    // Only admin or owner can delete
    if ($logged_in_user['role'] !== 'admin' && $post['user_id'] != $logged_in_user['id']) {
        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        } else {
            $_SESSION['error'] = 'Unauthorized';
            header('Location: /users/user-page');
            exit;
        }
    }

    // Delete media files if exist
    if (!empty($post['media_path'])) {
        $media_files = json_decode($post['media_path'], true) ?: [$post['media_path']];
        foreach ($media_files as $media) {
            if (file_exists($media)) {
                @unlink($media);
            }
        }
    }

    // Delete post from database
    if ($this->UsersModel->delete_post($id)) {
        // If admin deleted another user's post, send notification
        $isAdminDeletion = ($logged_in_user['role'] === 'admin' && $post['user_id'] != $logged_in_user['id']);
        
        if ($isAdminDeletion) {
            $notification_data = [
                'user_id' => $post['user_id'],
                'actor_id' => $logged_in_user['id'],
                'post_id' => null,
                'comment_id' => null,
                'type' => 'admin_post_removed',
                'message' => 'Your post was removed by an administrator for violating our Community Guidelines (e.g., hate speech, harassment, explicit content).'
            ];
            $this->UsersModel->create_notification($notification_data);
        }
        
        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Post deleted successfully!', 'redirect' => '/users/user-page']);
            exit;
        } else {
            $_SESSION['success'] = 'Post deleted successfully!';
            header('Location: /users/user-page');
            exit;
        }
    } else {
        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Failed to delete post']);
            exit;
        } else {
            $_SESSION['error'] = 'Failed to delete post';
            header('Location: /users/user-page');
            exit;
        }
    }
}
public function report_post()
{
    header('Content-Type: application/json');
    
    if (!isset($_SESSION['user'])) {
        echo json_encode(['success' => false, 'message' => 'Not logged in']);
        return;
    }

    $this->call->model('UsersModel');
    
    $post_id = $this->io->post('post_id');
    $reason = $this->io->post('reason');
    
    if (!$post_id || !$reason) {
        echo json_encode(['success' => false, 'message' => 'Missing required fields']);
        return;
    }

    $report_data = [
        'post_id' => $post_id,
        'reporter_id' => $_SESSION['user']['id'],
        'reason' => $reason,
        'status' => 'pending'
    ];

    if ($this->UsersModel->create_report($report_data)) {
        echo json_encode(['success' => true, 'message' => 'Report submitted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to submit report']);
    }
}

public function categories()
{
    if (!isset($_SESSION['user'])) {
        redirect('/'); // send to Login if not logged in
        return;
    }

    $this->call->model('UsersModel');
    $logged_in_user = $_SESSION['user'];
    $user_id = $logged_in_user['id'];
    $unread_notifications = $this->UsersModel->get_unread_notifications_count($user_id);

    $categories = [
        'Food', 
        'Travel', 
        'Technology', 
        'Lifestyle',
        'Sports',
        'Entertainment',
        'Education',
        'Health & Fitness',
        'Fashion',
        'Gaming',
        'Music',
        'Art & Design',
        'Business',
        'News',
        'Photography',
        'Science'
    ];

    $data = [
        'user' => $logged_in_user,
        'unreadCount' => $unread_notifications,
        'categories' => $categories
    ];

    $this->call->view('/pages/Categories', $data);
}

public function filter_by_category($category)
{
    if (!isset($_SESSION['user'])) {
        redirect('/'); // redirect to Login if not logged in
        return;
    }

    $this->call->model('UsersModel');

    $logged_in_user = $_SESSION['user'];
    $user_id = $logged_in_user['id'];

    // Validate category
    $valid_categories = [
        'Food', 
        'Travel', 
        'Technology', 
        'Lifestyle',
        'Sports',
        'Entertainment',
        'Education',
        'Health & Fitness',
        'Fashion',
        'Gaming',
        'Music',
        'Art & Design',
        'Business',
        'News',
        'Photography',
        'Science'
    ];
    if (!in_array($category, $valid_categories)) {
        redirect('/categories'); // redirect to categories page if invalid
        return;
    }

    // Fetch posts by category
    $posts = $this->UsersModel->get_posts_by_category($category);

    if (!empty($posts)) {
        foreach ($posts as &$post) {
            $post['is_liked'] = $this->UsersModel->is_post_liked($post['post_id'], $user_id);
            $post['like_count'] = $this->UsersModel->get_like_count($post['post_id']);
            $post['comments'] = $this->UsersModel->get_comments_by_post($post['post_id']);

            if (!empty($post['comments'])) {
                foreach ($post['comments'] as &$comment) {
                    $comment['replies'] = $this->UsersModel->get_replies_by_comment($comment['comment_id']);
                }
            }
        }
    }

    $unread_notifications = $this->UsersModel->get_unread_notifications_count($user_id);

    $data = [
        'user' => $logged_in_user,
        'posts' => $posts ?: [],
        'unreadCount' => $unread_notifications,
        'selectedCategory' => $category
    ];

    $this->call->view('/pages/UserPage', $data);
}


// Toggle like
public function toggle_like($id) {
    $this->call->model('UsersModel');
    $user_id = $_SESSION['user']['id'] ?? null;
    if (!$user_id) redirect('/Login');

    $post = $this->UsersModel->get_post_by_id($id);
    if (!$post) redirect('/');

    // Check if this is a like or unlike
    $is_liked = $this->UsersModel->is_post_liked($id, $user_id);
    $this->UsersModel->like_post($id, $user_id);

    // Only create notification for new likes, not unlikes
    if (!$is_liked && $post['user_id'] != $user_id) {
        $notification_data = [
            'user_id' => $post['user_id'], // Notify the post owner
            'actor_id' => $user_id,        // The user who liked
            'post_id' => $id,              // The post that was liked
            'type' => 'like',
            'message' => 'liked your post: ' . (strlen($post['content']) > 30 ? substr($post['content'], 0, 30) . '...' : $post['content']),
            'created_at' => current_manila_datetime()
        ];
        $this->UsersModel->create_notification($notification_data);
    }

    redirect($_SERVER['HTTP_REFERER'] ?? '/');
}

// Toggle repost
public function toggle_repost($id) {
    header('Content-Type: application/json');
    
    if (!isset($_SESSION['user'])) {
        echo json_encode(['success' => false, 'message' => 'Not logged in']);
        return;
    }

    $this->call->model('UsersModel');
    $user_id = $_SESSION['user']['id'];
    
    $result = $this->UsersModel->toggle_repost($user_id, $id);
    
    if ($result['success']) {
        // Create notification when repost is added
        if ($result['action'] === 'added') {
            $post = $this->UsersModel->get_post_by_id($id);
            
            // Don't notify if user reposts their own post
            if ($post && $post['user_id'] != $user_id) {
                $notification_data = [
                    'user_id' => $post['user_id'],
                    'actor_id' => $user_id,
                    'type' => 'repost',
                    'message' => 'reposted your post: ' . (strlen($post['content']) > 30 ? substr($post['content'], 0, 30) . '...' : $post['content']),
                    'post_id' => $id,
                    'comment_id' => null,
                    'reply_id' => null,
                    'is_read' => 0,
                    'created_at' => date('Y-m-d H:i:s')
                ];
                $this->UsersModel->create_notification($notification_data);
            }
        }
        
        // Get updated count
        $count = $this->UsersModel->get_repost_count($id);
        echo json_encode([
            'success' => true,
            'action' => $result['action'],
            'count' => $count
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to toggle repost']);
    }
}

// Add comment
public function add_comment($id) {
    $this->call->model('UsersModel');
    $user_id = $_SESSION['user']['id'] ?? null;
    if (!$user_id) redirect('/Login');

    $content = trim($this->io->post('content'));
    if (!$content) redirect($_SERVER['HTTP_REFERER'] ?? '/');

    $post = $this->UsersModel->get_post_by_id($id);
    if (!$post) redirect('/');

    $comment_data = [
        'post_id' => $id,
        'user_id' => $user_id,
        'content' => $content,
        'created_at' => current_manila_datetime()
    ];
    
    $comment_id = $this->UsersModel->add_comment($comment_data);
    
    // Only create notification if the commenter is not the post owner
    if ($post['user_id'] != $user_id) {
        $notification_data = [
            'user_id' => $post['user_id'], // Notify the post owner
            'actor_id' => $user_id,        // The user who commented
            'post_id' => $id,              // The post that was commented on
            'comment_id' => $comment_id,   // The new comment
            'type' => 'comment',
            'message' => 'commented on your post: ' . (strlen($content) > 30 ? substr($content, 0, 30) . '...' : $content),
            'created_at' => current_manila_datetime()
        ];
        $this->UsersModel->create_notification($notification_data);
    }
    
    redirect($_SERVER['HTTP_REFERER'] ?? '/');
}

// Delete comment
public function delete_comment($id) {
    $this->call->model('UsersModel');
    $user_id = $_SESSION['user']['id'] ?? null;
    if (!$user_id) redirect('/Login');

    $comment = $this->UsersModel->get_comment_by_id($id);
    if ($comment && ($comment['user_id'] == $user_id || $_SESSION['user']['role'] === 'admin')) {
        $this->UsersModel->delete_comment($id);
    }
    redirect($_SERVER['HTTP_REFERER'] ?? '/');
}

// Add reply
public function add_reply($id) {
    $this->call->model('UsersModel');
    $user_id = $_SESSION['user']['id'] ?? null;
    if (!$user_id) redirect('/Login');

    $content = trim($this->io->post('content'));
    if (!$content) redirect($_SERVER['HTTP_REFERER'] ?? '/');

    // Get the comment being replied to
    $comment = $this->UsersModel->get_comment_by_id($id);
    if (!$comment) redirect('/');

    // Get the post for this comment
    $post = $this->UsersModel->get_post_by_id($comment['post_id']);
    if (!$post) redirect('/');

    $reply_data = [
        'comment_id' => $id,
        'user_id' => $user_id,
        'content' => $content,
        'created_at' => current_manila_datetime()
    ];
    
    $reply_id = $this->UsersModel->add_reply($reply_data);
    
    // Notify the comment author (if they're not the one replying)
    if ($comment['user_id'] != $user_id) {
        $notification_data = [
            'user_id' => $comment['user_id'], // Notify the comment author
            'actor_id' => $user_id,           // The user who replied
            'post_id' => $post['post_id'],    // The post where this happened
            'comment_id' => $id,              // The original comment
            'reply_id' => $reply_id,          // The new reply
            'type' => 'reply',
            'message' => 'replied to your comment: ' . (strlen($content) > 30 ? substr($content, 0, 30) . '...' : $content),
            'created_at' => current_manila_datetime()
        ];
        $this->UsersModel->create_notification($notification_data);
    }
    
    // Also notify the post owner if they're different from the comment author and the one replying
    if ($post['user_id'] != $user_id && $post['user_id'] != $comment['user_id']) {
        $notification_data = [
            'user_id' => $post['user_id'],    // Notify the post owner
            'actor_id' => $user_id,           // The user who replied
            'post_id' => $post['post_id'],    // The post where this happened
            'comment_id' => $id,              // The original comment
            'reply_id' => $reply_id,          // The new reply
            'type' => 'reply',
            'message' => 'replied to a comment on your post: ' . (strlen($content) > 20 ? substr($content, 0, 20) . '...' : $content),
            'created_at' => current_manila_datetime()
        ];
        $this->UsersModel->create_notification($notification_data);
    }
    
    redirect($_SERVER['HTTP_REFERER'] ?? '/');
}

// Delete reply
public function delete_reply($id) {
    $this->call->model('UsersModel');
    $user_id = $_SESSION['user']['id'] ?? null;
    if (!$user_id) redirect('/Login');

    // Fetch the reply directly using Lavalust DB
    $this->call->database();
    $reply = $this->db->table('replies')->where('reply_id', $id)->get();

    if (!$reply) {
        // Reply not found
        redirect($_SERVER['HTTP_REFERER'] ?? '/');
    }

    // Check ownership or admin
    if ($reply['user_id'] == $user_id || $_SESSION['user']['role'] === 'admin') {
        $this->UsersModel->delete_reply($id);
    }

    redirect($_SERVER['HTTP_REFERER'] ?? '/');
}

// ========== NOTIFICATIONS ENDPOINTS ==========
public function get_notifications()
{
    header('Content-Type: application/json');
    
    if (!isset($_SESSION['user'])) {
        echo json_encode(['success' => false, 'message' => 'Not logged in']);
        return;
    }

    $this->call->model('UsersModel');
    $user_id = $_SESSION['user']['id'];
    $notifications = $this->UsersModel->get_notifications($user_id);
    $unread_count = $this->UsersModel->get_unread_notifications_count($user_id);

    echo json_encode([
        'success' => true,
        'notifications' => $notifications ?: [],
        'unread_count' => $unread_count
    ]);
}

public function mark_notification_read() {
    header('Content-Type: application/json');

    if (!isset($_SESSION['user'])) {
        echo json_encode(['success' => false, 'message' => 'Not logged in']);
        return;
    }

    $user_id = $_SESSION['user']['id'];
    $this->call->model('UsersModel');

    $mark_all = $this->io->post('mark_all');
    if ($mark_all == '1') {
        // Mark all notifications as read
        $this->UsersModel->mark_all_notifications_as_read($user_id);

        // Update session data
        $_SESSION['unread_count'] = 0;

        // Refresh notifications in session
        $notifications = $this->UsersModel->get_notifications($user_id, 5);
        $_SESSION['notifications'] = $notifications;

        echo json_encode(['success' => true]);
        return;
    }

    $notification_id = $this->io->post('notification_id');
    if (!$notification_id) {
        echo json_encode(['success' => false, 'message' => 'Notification ID is required']);
        return;
    }

    // Verify the notification belongs to the user
    $notification = $this->UsersModel->get_notification_by_id($notification_id);
    if (!$notification || $notification['user_id'] != $user_id) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        return;
    }

    // Mark as read
    $this->UsersModel->mark_notification_as_read($notification_id);

    // Update session data
    if (isset($_SESSION['unread_count']) && $_SESSION['unread_count'] > 0) {
        $_SESSION['unread_count']--;
    }

    // Refresh notifications in session to reflect the change
    $notifications = $this->UsersModel->get_notifications($user_id, 5);
    $_SESSION['notifications'] = $notifications;

    echo json_encode(['success' => true]);
}
public function notifications_page()
{
    // Redirect if not logged in
    if (!isset($_SESSION['user'])) {
        redirect('/');
        return;
    }

    $this->call->model('UsersModel');

    $user_id = $_SESSION['user']['id'];
    $logged_in_user = $_SESSION['user'];

    // Fetch notifications
    $notifications = $this->UsersModel->get_notifications($user_id, 50);
    $unread_count = $this->UsersModel->get_unread_notifications_count($user_id);

    // Render LavaLust view (NO JSON)
    return $this->call->view('/pages/Notifications', [
        'logged_in_user' => $logged_in_user,
        'notifications' => $notifications ?: [],
        'unread_count' => $unread_count
    ]);
}

public function guidelines()
{
    $this->call->view('pages/Guidelines');
}

public function announcements_page()
{
    // Redirect if not logged in
    if (!isset($_SESSION['user'])) {
        redirect('/');
        return;
    }

    $this->call->model('UsersModel');

    $user_id = $_SESSION['user']['id'];
    $logged_in_user = $_SESSION['user'];

    // Fetch active announcements
    $announcements = $this->UsersModel->get_active_announcements();
    $unread_count = $this->UsersModel->get_unread_notifications_count($user_id);

    // Render view
    return $this->call->view('/pages/Announcements', [
        'logged_in_user' => $logged_in_user,
        'announcements' => $announcements ?: [],
        'unread_count' => $unread_count
    ]);
}


// ========== PROFILE METHODS ==========
public function profile()
{
    if (!isset($_SESSION['user'])) {
        redirect('/');
        return;
    }

    $this->call->model('UsersModel');

    $user_id = $_SESSION['user']['id'];
    $logged_in_user = $_SESSION['user'];

    $user = $this->UsersModel->get_user_by_id($user_id);
    if (!$user) {
        redirect('/');
        return;
    }

    $unread_notifications = $this->UsersModel->get_unread_notifications_count($user_id);
    
    // Fetch user's posts (own posts only for Posts tab)
    $posts = $this->UsersModel->get_posts_by_user($user_id);
    
    // Fetch user's reposted posts (for Reposts tab)
    $reposted_posts = $this->UsersModel->get_reposted_posts_by_user($user_id);
    
    // Mark reposted posts
    foreach ($reposted_posts as &$repost) {
        $repost['is_repost'] = true;
        $repost['reposted_by_user_id'] = $user_id;
    }
    unset($repost);

    // Add likes, comments, and replies info to own posts
    if (!empty($posts)) {
        foreach ($posts as &$post) {
            $post['is_liked'] = $this->UsersModel->is_post_liked($post['post_id'], $user_id);
            $post['like_count'] = $this->UsersModel->get_like_count($post['post_id']);
            $post['is_reposted'] = $this->UsersModel->is_reposted($post['post_id'], $user_id);
            $post['repost_count'] = $this->UsersModel->get_repost_count($post['post_id']);
            $post['comments'] = $this->UsersModel->get_comments_by_post($post['post_id']);

            if (!empty($post['comments'])) {
                foreach ($post['comments'] as &$comment) {
                    $comment['replies'] = $this->UsersModel->get_replies_by_comment($comment['comment_id']);
                }
                unset($comment);
            }
        }
        unset($post);
    }
    
    // Add likes, comments, and replies info to reposted posts
    if (!empty($reposted_posts)) {
        foreach ($reposted_posts as &$post) {
            $post['is_liked'] = $this->UsersModel->is_post_liked($post['post_id'], $user_id);
            $post['like_count'] = $this->UsersModel->get_like_count($post['post_id']);
            $post['is_reposted'] = $this->UsersModel->is_reposted($post['post_id'], $user_id);
            $post['repost_count'] = $this->UsersModel->get_repost_count($post['post_id']);
            $post['comments'] = $this->UsersModel->get_comments_by_post($post['post_id']);

            if (!empty($post['comments'])) {
                foreach ($post['comments'] as &$comment) {
                    $comment['replies'] = $this->UsersModel->get_replies_by_comment($comment['comment_id']);
                }
                unset($comment);
            }
        }
        unset($post);
    }

    $data = [
        'user' => $user,
        'logged_in_user' => $logged_in_user,
        'unread_notifications' => $unread_notifications,
        'posts' => $posts,  // Own posts only
        'reposted_posts' => $reposted_posts  // Reposts only
    ];

    $this->call->view('/pages/Profile', $data);
}

public function get_favorite_posts()
{
    header('Content-Type: application/json');
    
    if (!isset($_SESSION['user'])) {
        echo json_encode(['success' => false, 'message' => 'Not authenticated']);
        return;
    }
    
    try {
        // Get JSON input
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);
        
        if (!isset($data['post_ids']) || !is_array($data['post_ids']) || empty($data['post_ids'])) {
            echo json_encode(['success' => true, 'posts' => []]);
            return;
        }
        
        $post_ids = array_map('intval', $data['post_ids']);
        $current_user_id = $_SESSION['user']['id'];
        
        $this->call->model('UsersModel');
        
        // Build placeholders for IN clause
        $placeholders = implode(',', array_fill(0, count($post_ids), '?'));
        
        // Fetch posts - simple query like reposts
        $sql = "SELECT p.*, u.username, u.email, u.role, u.is_verifiedd
                FROM posts p
                JOIN users u ON u.id = p.user_id
                WHERE p.post_id IN ($placeholders)
                ORDER BY p.created_at DESC";
        
        $result = $this->db->raw($sql, $post_ids);
        $posts = is_array($result) ? $result : iterator_to_array($result);
        
        echo json_encode(['success' => true, 'posts' => $posts]);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
}

public function view_user($user_id)
{
    if (!isset($_SESSION['user'])) {
        redirect('/');
        return;
    }

    $this->call->model('UsersModel');
    $logged_in_user = $_SESSION['user'];

    // Get the user being viewed
    $user = $this->UsersModel->get_user_by_id($user_id);
    if (!$user) {
        redirect('/users/user-page');
        return;
    }

    $unread_notifications = $this->UsersModel->get_unread_notifications_count($logged_in_user['id']);
    
    // Fetch this user's posts (own posts only for Posts tab)
    $posts = $this->UsersModel->get_posts_by_user($user_id);
    
    // Fetch user's reposted posts (for Reposts tab)
    $reposted_posts = $this->UsersModel->get_reposted_posts_by_user($user_id);
    
    // Mark reposted posts
    foreach ($reposted_posts as &$repost) {
        $repost['is_repost'] = true;
        $repost['reposted_by_user_id'] = $user_id;
    }
    unset($repost);

    // Add likes, comments, and replies info to own posts
    if (!empty($posts)) {
        foreach ($posts as &$post) {
            $post['is_liked'] = $this->UsersModel->is_post_liked($post['post_id'], $logged_in_user['id']);
            $post['like_count'] = $this->UsersModel->get_like_count($post['post_id']);
            $post['is_reposted'] = $this->UsersModel->is_reposted($post['post_id'], $logged_in_user['id']);
            $post['repost_count'] = $this->UsersModel->get_repost_count($post['post_id']);
            $post['comments'] = $this->UsersModel->get_comments_by_post($post['post_id']);

            if (!empty($post['comments'])) {
                foreach ($post['comments'] as &$comment) {
                    $comment['replies'] = $this->UsersModel->get_replies_by_comment($comment['comment_id']);
                }
                unset($comment);
            }
        }
        unset($post);
    }
    
    // Add likes, comments, and replies info to reposted posts
    if (!empty($reposted_posts)) {
        foreach ($reposted_posts as &$post) {
            $post['is_liked'] = $this->UsersModel->is_post_liked($post['post_id'], $logged_in_user['id']);
            $post['like_count'] = $this->UsersModel->get_like_count($post['post_id']);
            $post['is_reposted'] = $this->UsersModel->is_reposted($post['post_id'], $logged_in_user['id']);
            $post['repost_count'] = $this->UsersModel->get_repost_count($post['post_id']);
            $post['comments'] = $this->UsersModel->get_comments_by_post($post['post_id']);

            if (!empty($post['comments'])) {
                foreach ($post['comments'] as &$comment) {
                    $comment['replies'] = $this->UsersModel->get_replies_by_comment($comment['comment_id']);
                }
                unset($comment);
            }
        }
        unset($post);
    }

    $data = [
        'user' => $user,
        'logged_in_user' => $logged_in_user,
        'unread_notifications' => $unread_notifications,
        'posts' => $posts,  // Own posts only
        'reposted_posts' => $reposted_posts,  // Reposts only
        'is_own_profile' => ($logged_in_user['id'] == $user_id)
    ];

    $this->call->view('/pages/Profile', $data);
}


public function update_profile()
{
    header('Content-Type: application/json');
    
    if (!isset($_SESSION['user'])) {
        echo json_encode(['success' => false, 'message' => 'Not logged in']);
        return;
    }

    $this->call->model('UsersModel');
    $user_id = $_SESSION['user']['id'];
    $logged_in_user = $_SESSION['user'];

    if ($this->io->method() === 'post') {
        $username = $this->io->post('username');
        $email = $this->io->post('email');

        $user = $this->UsersModel->get_user_by_id($user_id);

        if (!$this->UsersModel->is_username_unique($username, $user_id)) {
            echo json_encode(['success' => false, 'message' => 'Username already exists. Please choose a different username.']);
            return;
        }

        $data = [
            'username' => $username,
            'email' => $email
        ];

        if ($this->UsersModel->update($user_id, $data)) {
            $_SESSION['user']['username'] = $username;
            $_SESSION['user']['email'] = $email;
            
            echo json_encode([
                'success' => true,
                'message' => 'Profile updated successfully!',
                'user' => $_SESSION['user']
            ]);
            return;
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update profile.']);
            return;
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid request method']);
        return;
    }
}

// ========== ADMIN METHODS ==========
public function admin_members_page()
{
    // Ensure session is started and require Login
    $this->ensureSession();
    if (!isset($_SESSION['user'])) {
        redirect('/');
        return;
    }

    // Only allow admins to view this page
    if (($_SESSION['user']['role'] ?? '') !== 'admin') {
        // Redirect non-admins away
        redirect('/users/user-page');
        return;
    }

    $this->call->model('UsersModel');
    $unread = $this->UsersModel->get_unread_notifications_count($_SESSION['user']['id']);

    // Pagination and search input from query params
    $page = (int) ($this->io->get('page') ?? 1);
    $per_page = (int) ($this->io->get('per_page') ?? 10);
    $q = trim($this->io->get('q') ?? '');

    if ($page < 1) $page = 1;
    if ($per_page < 1) $per_page = 10;

    $result = $this->UsersModel->page($q, $per_page, $page);
    $users = $result['records'] ?? [];
    $pagination = [
        'page' => $page,
        'per_page' => $per_page,
        'total_rows' => $result['total_rows'] ?? count($users),
        'total_pages' => max(1, (int) ceil(($result['total_rows'] ?? count($users)) / $per_page))
    ];

    $flash_error = $_SESSION['error_message'] ?? null;
    $flash_success = $_SESSION['success_message'] ?? null;

    // clear flashes after reading
    unset($_SESSION['error_message'], $_SESSION['success_message']);

    return $this->call->view('pages/Members', [
        'user' => $_SESSION['user'],
        'unreadCount' => $unread,
        'notifications' => $this->UsersModel->get_notifications($_SESSION['user']['id'], 5),
        'users' => $users,
        'pagination' => $pagination,
        'search' => $q,
        'error' => $flash_error,
        'success' => $flash_success
    ]);
}

public function admin_create_member_page()
{
    $this->ensureSession();
    if (!isset($_SESSION['user'])) {
        redirect('/');
        return;
    }

    if (($_SESSION['user']['role'] ?? '') !== 'admin') {
        redirect('/users/user-page');
        return;
    }

    $this->call->model('UsersModel');
    $unread = $this->UsersModel->get_unread_notifications_count($_SESSION['user']['id']);

    // Handle form submission
    if ($this->io->method() === 'post') {
        $username = trim($this->io->post('username') ?? '');
        $email = trim($this->io->post('email') ?? '');
        $password = $this->io->post('password') ?? '';
        $role = trim($this->io->post('role') ?? 'user');

        $errors = [];
        if ($username === '') {
            $errors[] = 'Username is required.';
        }
        if ($email === '') {
            $errors[] = 'Email is required.';
        }
        if ($password === '') {
            $errors[] = 'Password is required.';
        }
        if (!empty($errors)) {
            $_SESSION['error_message'] = implode(' ', $errors);
            return $this->call->view('pages/MemberCreate', [
                'user' => $_SESSION['user'],
                'unreadCount' => $unread,
                'notifications' => $this->UsersModel->get_notifications($_SESSION['user']['id'], 5),
                'error' => $_SESSION['error_message']
            ]);
        }

        if (!$this->UsersModel->is_username_unique($username)) {
            $_SESSION['error_message'] = 'Username already exists.';
            return $this->call->view('pages/MemberCreate', ['user' => $_SESSION['user'], 'unreadCount'=>$unread, 'notifications'=>$this->UsersModel->get_notifications($_SESSION['user']['id'], 5), 'error'=>$_SESSION['error_message']]);
        }

        if ($this->UsersModel->is_email_exists($email)) {
            $_SESSION['error_message'] = 'Email already exists.';
            return $this->call->view('pages/MemberCreate', ['user' => $_SESSION['user'], 'unreadCount'=>$unread, 'notifications'=>$this->UsersModel->get_notifications($_SESSION['user']['id'], 5), 'error'=>$_SESSION['error_message']]);
        }

        $this->UsersModel->insert([
            'username'=>$username,
            'email'=>$email,
            'password'=>password_hash($password, PASSWORD_BCRYPT),
            'role'=>$role,
            'is_verified'=>1,
            'created_at'=>current_manila_datetime()
        ]);

        $_SESSION['success_message'] = 'User created successfully.';
        redirect('/admin/members');
        return;
    }

    return $this->call->view('pages/MemberCreate', [
        'user' => $_SESSION['user'],
        'unreadCount' => $unread,
        'notifications' => $this->UsersModel->get_notifications($_SESSION['user']['id'], 5),
        'error' => $_SESSION['error_message'] ?? null,
        'success' => $_SESSION['success_message'] ?? null
    ]);
}

public function admin_edit_member_page($id)
{
    $this->ensureSession();
    if (!isset($_SESSION['user'])) {
        redirect('/');
        return;
    }

    $logged = $_SESSION['user'];
    $is_self_edit = ((int) ($logged['id'] ?? 0) === (int) $id) && (isset($_GET['self']) && $_GET['self'] === '1');

    // Allow access if admin OR editing own profile with ?self=1
    if ((($logged['role'] ?? '') !== 'admin') && !$is_self_edit) {
        redirect('/users/user-page');
        return;
    }

    $this->call->model('UsersModel');
    $unread = $this->UsersModel->get_unread_notifications_count($_SESSION['user']['id']);

    $target = $this->UsersModel->get_user_by_id($id);
    if (!$target) {
        $_SESSION['error_message'] = 'User not found.';
        redirect('/admin/members');
        return;
    }

    // Handle POST update
    if ($this->io->method() === 'post') {
        $username = trim($this->io->post('username') ?? '');
        $email = trim($this->io->post('email') ?? '');
        $bio = trim($this->io->post('bio') ?? '');
        $role = trim($this->io->post('role') ?? '');

        if ($username === '' || $email === '') {
            $_SESSION['error_message'] = 'Username and email are required.';
            return $this->call->view('pages/MemberUpdate', ['user'=>$_SESSION['user'], 'unreadCount'=>$unread, 'notifications'=>$this->UsersModel->get_notifications($_SESSION['user']['id'], 5), 'target'=>$target, 'error'=>$_SESSION['error_message']]);
        }

        if (!$this->UsersModel->is_username_unique($username, $id)) {
            $_SESSION['error_message'] = 'Username already exists.';
            return $this->call->view('pages/MemberUpdate', ['user'=>$_SESSION['user'], 'unreadCount'=>$unread, 'notifications'=>$this->UsersModel->get_notifications($_SESSION['user']['id'], 5), 'target'=>$target, 'error'=>$_SESSION['error_message']]);
        }

        $update_data = ['username'=>$username,'email'=>$email,'bio'=>$bio];

        // Only admins can update the role, and not for self-edit
        if (($logged['role'] ?? '') === 'admin' && !$is_self_edit) {
            if ($role === '') {
                $_SESSION['error_message'] = 'Role is required.';
                return $this->call->view('pages/MemberUpdate', ['user'=>$_SESSION['user'], 'unreadCount'=>$unread, 'notifications'=>$this->UsersModel->get_notifications($_SESSION['user']['id'], 5), 'target'=>$target, 'error'=>$_SESSION['error_message']]);
            }
            $update_data['role'] = $role;
        }

        $this->UsersModel->update($id, $update_data);
        
        // Update session if editing own profile
        if ($is_self_edit) {
            $updated_user = $this->UsersModel->get_user_by_id($id);
            $_SESSION['user'] = $updated_user;
        }
        
        $_SESSION['success_message'] = 'User updated successfully.';
        
        // Redirect to profile if self-edit, otherwise to members list
        if ($is_self_edit) {
            redirect('/users/profile');
        } else {
            redirect('/admin/members');
        }
        return;
    }

    return $this->call->view('pages/MemberUpdate', [
        'user' => $_SESSION['user'],
        'unreadCount' => $unread,
        'notifications' => $this->UsersModel->get_notifications($_SESSION['user']['id'], 5),
        'target' => $target,
        'error' => $_SESSION['error_message'] ?? null,
        'success' => $_SESSION['success_message'] ?? null,
        'can_edit_role' => (($logged['role'] ?? '') === 'admin'),
        'is_self' => $is_self_edit
    ]);
}

public function admin_delete_member($id)
{
    $this->ensureSession();
    $this->requireAdmin();
    $this->call->model('UsersModel');

    $admin = $_SESSION['user'] ?? null;
    if ($admin && (int)$admin['id'] === (int)$id) {
        $_SESSION['error_message'] = 'You cannot delete your own account.';
        redirect('/admin/members');
        return;
    }

    if ($this->UsersModel->delete($id)) {
        $_SESSION['success_message'] = 'User deleted successfully.';
    } else {
        $_SESSION['error_message'] = 'Failed to delete user.';
    }
    redirect('/admin/members');
}

public function search()
{
    header('Content-Type: application/json');

    if (!isset($_SESSION['user'])) {
        echo json_encode(['success' => false, 'message' => 'Not logged in']);
        return;
    }

    $this->call->model('UsersModel');
    $q = trim($this->io->get('q') ?? '');

    if ($q === '') {
        echo json_encode(['success' => true, 'users' => [], 'posts' => []]);
        return;
    }

    // Search users by username only
    $user_results = $this->UsersModel->db->table('users')
        ->like('username', '%'.$q.'%')
        ->get_all();

    // Search posts by category OR by author username
    $post_results = $this->UsersModel->db->table('posts')
        ->join('users', 'users.id = posts.user_id')
        ->group_start() // open parentheses for OR condition
            ->like('posts.category', '%'.$q.'%')
            ->or_like('users.username', '%'.$q.'%')
        ->group_end() // close parentheses
        ->order_by('posts.created_at', 'DESC')
        ->get_all();

    echo json_encode([
        'success' => true,
        'query' => $q,
        'users' => $user_results ?: [],
        'posts' => $post_results ?: []
    ]);
}

// ========== ADMIN MODERATION METHODS ==========

public function admin_reports_page()
{
    $this->ensureSession();
    $this->requireAdmin();
    
    $this->call->model('UsersModel');
    
    $reports = $this->UsersModel->get_pending_reports();
    $unread = $this->UsersModel->get_unread_notifications_count($_SESSION['user']['id']);
    
    $this->call->view('pages/AdminReports', [
        'user' => $_SESSION['user'],
        'unreadCount' => $unread,
        'notifications' => $this->UsersModel->get_notifications($_SESSION['user']['id'], 5),
        'reports' => $reports
    ]);
}

public function admin_review_report($id)
{
    header('Content-Type: application/json');
    $this->ensureSession();
    $this->requireAdmin();
    
    $this->call->model('UsersModel');
    
    $action = $this->io->post('action'); // approve, warn, delete, suspend
    $admin_notes = $this->io->post('notes');
    
    $report = $this->UsersModel->get_report_by_id($id);
    
    if (!$report) {
        echo json_encode(['success' => false, 'message' => 'Report not found']);
        return;
    }
    
    // Update report status
    $update_data = [
        'status' => 'reviewed',
        'admin_action' => $action,
        'admin_id' => $_SESSION['user']['id'],
        'admin_notes' => $admin_notes,
        'reviewed_at' => date('Y-m-d H:i:s')
    ];
    
    $this->UsersModel->update_report($id, $update_data);
    
    // Take action based on decision
    switch ($action) {
        case 'delete':
            // Delete the post
            $this->UsersModel->delete_post($report['post_id']);
            
            // Notify the poster
            $notification_data = [
                'user_id' => $report['poster_id'],
                'actor_id' => $_SESSION['user']['id'],
                'post_id' => null,
                'comment_id' => null,
                'type' => 'admin_post_removed',
                'message' => 'Your post was removed after review for violating our Community Guidelines: ' . $report['reason']
            ];
            $this->UsersModel->create_notification($notification_data);
            break;
            
        case 'warn':
            // Send warning notification
            $notification_data = [
                'user_id' => $report['poster_id'],
                'actor_id' => $_SESSION['user']['id'],
                'post_id' => $report['post_id'],
                'comment_id' => null,
                'type' => 'admin_warning',
                'message' => 'Warning: Your post has been flagged. Please review our Community Guidelines. Reason: ' . $report['reason']
            ];
            $this->UsersModel->create_notification($notification_data);
            break;
            
        case 'suspend':
            // Update user role to suspended (you can create a suspended status)
            $this->UsersModel->update($report['poster_id'], ['role' => 'suspended']);
            
            // Delete the post
            $this->UsersModel->delete_post($report['post_id']);
            
            // Notify the user
            $notification_data = [
                'user_id' => $report['poster_id'],
                'actor_id' => $_SESSION['user']['id'],
                'post_id' => null,
                'comment_id' => null,
                'type' => 'admin_suspended',
                'message' => 'Your account has been suspended due to Community Guidelines violations. Contact support for more information.'
            ];
            $this->UsersModel->create_notification($notification_data);
            break;
    }
    
    echo json_encode(['success' => true, 'message' => 'Report reviewed successfully']);
}

public function admin_hashtags_page()
{
    $this->ensureSession();
    $this->requireAdmin();
    
    $this->call->model('UsersModel');
    
    $banned_hashtags = $this->UsersModel->get_banned_hashtags();
    $unread = $this->UsersModel->get_unread_notifications_count($_SESSION['user']['id']);
    
    $this->call->view('pages/AdminHashtags', [
        'user' => $_SESSION['user'],
        'unreadCount' => $unread,
        'notifications' => $this->UsersModel->get_notifications($_SESSION['user']['id'], 5),
        'banned_hashtags' => $banned_hashtags
    ]);
}

public function admin_ban_hashtag()
{
    header('Content-Type: application/json');
    $this->ensureSession();
    $this->requireAdmin();
    
    $this->call->model('UsersModel');
    
    $hashtag = $this->io->post('hashtag');
    $reason = $this->io->post('reason');
    
    if (!$hashtag) {
        echo json_encode(['success' => false, 'message' => 'Hashtag required']);
        return;
    }
    
    if ($this->UsersModel->add_banned_hashtag($hashtag, $_SESSION['user']['id'], $reason)) {
        echo json_encode(['success' => true, 'message' => 'Hashtag banned successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to ban hashtag']);
    }
}

public function admin_unban_hashtag($id)
{
    header('Content-Type: application/json');
    $this->ensureSession();
    $this->requireAdmin();
    
    $this->call->model('UsersModel');
    
    if ($this->UsersModel->delete_banned_hashtag($id)) {
        echo json_encode(['success' => true, 'message' => 'Hashtag unbanned successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to unban hashtag']);
    }
}

public function check_banned_hashtags()
{
    header('Content-Type: application/json');
    
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);
    
    if (!isset($data['hashtags']) || !is_array($data['hashtags'])) {
        echo json_encode(['banned' => []]);
        return;
    }
    
    $this->call->model('UsersModel');
    
    $banned = [];
    foreach ($data['hashtags'] as $hashtag) {
        if ($this->UsersModel->is_hashtag_banned($hashtag)) {
            $banned[] = $hashtag;
        }
    }
    
    echo json_encode(['banned' => $banned]);
}

public function admin_flagged_content_page()
{
    $this->ensureSession();
    $this->requireAdmin();
    
    $this->call->model('UsersModel');
    
    $flagged_content = $this->UsersModel->get_flagged_content('pending');
    $unread = $this->UsersModel->get_unread_notifications_count($_SESSION['user']['id']);
    
    $this->call->view('pages/AdminFlaggedContent', [
        'user' => $_SESSION['user'],
        'unreadCount' => $unread,
        'notifications' => $this->UsersModel->get_notifications($_SESSION['user']['id'], 5),
        'flagged_content' => $flagged_content
    ]);
}

public function admin_review_flagged_content($flag_id)
{
    header('Content-Type: application/json');
    $this->ensureSession();
    $this->requireAdmin();
    
    $this->call->model('UsersModel');
    
    $action = $this->io->post('action'); // approved, warned, removed
    
    // Get flag details first
    $flag = $this->UsersModel->db->table('flagged_content')
                                ->where('flag_id', $flag_id)
                                ->get();
    
    if (!$flag) {
        echo json_encode(['success' => false, 'message' => 'Flag not found']);
        return;
    }
    
    // Update flag status
    if ($this->UsersModel->update_flag_status($flag_id, 'reviewed', $_SESSION['user']['id'])) {
        
        if ($action === 'removed') {
            // Delete the post
            if (isset($flag['post_id'])) {
                $this->UsersModel->delete_post($flag['post_id']);
                
                // Notify user about removal
                $notification_data = [
                    'user_id' => $flag['user_id'],
                    'actor_id' => $_SESSION['user']['id'],
                    'post_id' => null,
                    'comment_id' => null,
                    'type' => 'admin_post_removed',
                    'message' => 'Your post was removed for violating content policy: ' . str_replace('_', ' ', $flag['flag_type']),
                    'created_at' => date('Y-m-d H:i:s')
                ];
                $this->UsersModel->create_notification($notification_data);
            }
            echo json_encode(['success' => true, 'message' => 'Content removed and user notified']);
            
        } elseif ($action === 'warned') {
            // Send warning notification to user
            $violation_type = str_replace('_', ' ', ucwords($flag['flag_type'], '_'));
            $notification_data = [
                'user_id' => $flag['user_id'],
                'actor_id' => $_SESSION['user']['id'],
                'post_id' => null, // Set to null so modal opens instead of redirecting
                'comment_id' => null,
                'type' => 'admin_warning',
                'message' => '⚠️ Warning: Your post may violate our ' . $violation_type . ' policy. Click to review our Community Guidelines.',
                'created_at' => date('Y-m-d H:i:s')
            ];
            $this->UsersModel->create_notification($notification_data);
            echo json_encode(['success' => true, 'message' => 'Warning sent to user']);
            
        } elseif ($action === 'approved') {
            // Just mark as reviewed, no action needed
            echo json_encode(['success' => true, 'message' => 'Content approved as safe']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to review flag']);
    }
}

public function admin_filter_keywords_page()
{
    $this->ensureSession();
    $this->requireAdmin();
    
    $this->call->model('UsersModel');
    
    $keywords = $this->UsersModel->get_filter_keywords(null, false); // Get all including inactive
    $unread = $this->UsersModel->get_unread_notifications_count($_SESSION['user']['id']);
    
    $this->call->view('pages/AdminFilterKeywords', [
        'user' => $_SESSION['user'],
        'unreadCount' => $unread,
        'notifications' => $this->UsersModel->get_notifications($_SESSION['user']['id'], 5),
        'keywords' => $keywords
    ]);
}

public function admin_add_filter_keyword()
{
    header('Content-Type: application/json');
    $this->ensureSession();
    $this->requireAdmin();
    
    $this->call->model('UsersModel');
    
    $keyword = $this->io->post('keyword');
    $category = $this->io->post('category');
    $severity = $this->io->post('severity');
    
    if ($this->UsersModel->add_filter_keyword($keyword, $category, $severity)) {
        echo json_encode(['success' => true, 'message' => 'Keyword added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add keyword']);
    }
}

public function admin_delete_filter_keyword($keyword_id)
{
    header('Content-Type: application/json');
    $this->ensureSession();
    $this->requireAdmin();
    
    $this->call->model('UsersModel');
    
    if ($this->UsersModel->delete_filter_keyword($keyword_id)) {
        echo json_encode(['success' => true, 'message' => 'Keyword deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete keyword']);
    }
}

public function admin_toggle_filter_keyword($keyword_id)
{
    header('Content-Type: application/json');
    $this->ensureSession();
    $this->requireAdmin();
    
    $this->call->model('UsersModel');
    
    $status = $this->io->post('status');
    
    if ($this->UsersModel->toggle_keyword_status($keyword_id, $status)) {
        echo json_encode(['success' => true, 'message' => 'Keyword status updated']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update status']);
    }
}

public function admin_ban_user($id)
{
    header('Content-Type: application/json');
    $this->ensureSession();
    $this->requireAdmin();
    
    $this->call->model('UsersModel');
    
    $ban_type = $this->io->post('ban_type'); // permanent or temporary
    $reason = $this->io->post('reason');
    $days = $this->io->post('days'); // for temporary bans
    
    $expires_at = null;
    if ($ban_type === 'temporary' && $days) {
        $expires_at = date('Y-m-d H:i:s', strtotime("+$days days"));
    }
    
    if ($this->UsersModel->ban_user($id, $ban_type, $reason, $expires_at)) {
        // Send notification
        $message = $ban_type === 'permanent' 
            ? "Your account has been permanently banned. Reason: $reason" 
            : "Your account has been temporarily banned for $days days. Reason: $reason";
        
        $notification_data = [
            'user_id' => $id,
            'actor_id' => $_SESSION['user']['id'],
            'post_id' => null,
            'comment_id' => null,
            'type' => 'admin_banned',
            'message' => $message
        ];
        $this->UsersModel->create_notification($notification_data);
        
        echo json_encode(['success' => true, 'message' => 'User banned successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to ban user']);
    }
}

public function admin_unban_user($id)
{
    header('Content-Type: application/json');
    $this->ensureSession();
    $this->requireAdmin();
    
    $this->call->model('UsersModel');
    
    if ($this->UsersModel->unban_user($id)) {
        // Send notification
        $notification_data = [
            'user_id' => $id,
            'actor_id' => $_SESSION['user']['id'],
            'post_id' => null,
            'comment_id' => null,
            'type' => 'admin_unbanned',
            'message' => 'Your account has been unbanned. Welcome back!'
        ];
        $this->UsersModel->create_notification($notification_data);
        
        echo json_encode(['success' => true, 'message' => 'User unbanned successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to unban user']);
    }
}

public function admin_shadow_ban_user($id)
{
    header('Content-Type: application/json');
    $this->ensureSession();
    $this->requireAdmin();
    
    $this->call->model('UsersModel');
    
    $status = $this->io->post('status'); // 1 or 0
    
    if ($this->UsersModel->shadow_ban_user($id, $status)) {
        echo json_encode(['success' => true, 'message' => $status ? 'User shadow banned' : 'Shadow ban removed']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update shadow ban status']);
    }
}

public function admin_verify_user($id)
{
    header('Content-Type: application/json');
    $this->ensureSession();
    $this->requireAdmin();
    
    $this->call->model('UsersModel');
    
    $status = $this->io->post('status'); // 1 or 0
    
    if ($this->UsersModel->verify_user($id, $status)) {
        if ($status) {
            // Send notification for verified badge
            $notification_data = [
                'user_id' => $id,
                'actor_id' => $_SESSION['user']['id'],
                'post_id' => null,
                'comment_id' => null,
                'type' => 'admin_verified',
                'message' => 'Congratulations! Your account has been verified with a blue badge.'
            ];
            $this->UsersModel->create_notification($notification_data);
        }
        
        echo json_encode(['success' => true, 'message' => $status ? 'User verified' : 'Verification removed']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update verification status']);
    }
}

public function admin_announcements_page()
{
    $this->ensureSession();
    $this->requireAdmin();
    
    $this->call->model('UsersModel');
    
    $announcements = $this->UsersModel->get_all_announcements();
    $unread = $this->UsersModel->get_unread_notifications_count($_SESSION['user']['id']);
    
    $this->call->view('pages/AdminAnnouncements', [
        'user' => $_SESSION['user'],
        'unreadCount' => $unread,
        'notifications' => $this->UsersModel->get_notifications($_SESSION['user']['id'], 5),
        'announcements' => $announcements
    ]);
}

public function admin_create_announcement()
{
    header('Content-Type: application/json');
    $this->ensureSession();
    $this->requireAdmin();
    
    $this->call->model('UsersModel');
    
    $title = $this->io->post('title');
    $content = $this->io->post('content');
    $type = $this->io->post('type');
    $priority = $this->io->post('priority');
    $expires_days = $this->io->post('expires_days');
    
    $expires_at = null;
    if ($expires_days && $expires_days > 0) {
        $expires_at = date('Y-m-d H:i:s', strtotime("+$expires_days days"));
    }
    
    $data = [
        'admin_id' => $_SESSION['user']['id'],
        'title' => $title,
        'content' => $content,
        'type' => $type,
        'priority' => $priority,
        'expires_at' => $expires_at,
        'is_active' => 1
    ];
    
    if ($this->UsersModel->create_announcement($data)) {
        echo json_encode(['success' => true, 'message' => 'Announcement created successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to create announcement']);
    }
}

public function admin_toggle_announcement($announcement_id)
{
    header('Content-Type: application/json');
    $this->ensureSession();
    $this->requireAdmin();
    
    $this->call->model('UsersModel');
    
    $status = $this->io->post('status');
    
    if ($this->UsersModel->update_announcement($announcement_id, ['is_active' => $status ? 1 : 0])) {
        echo json_encode(['success' => true, 'message' => 'Announcement updated']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update announcement']);
    }
}

public function admin_delete_announcement($announcement_id)
{
    header('Content-Type: application/json');
    $this->ensureSession();
    $this->requireAdmin();
    
    $this->call->model('UsersModel');
    
    if ($this->UsersModel->delete_announcement($announcement_id)) {
        echo json_encode(['success' => true, 'message' => 'Announcement deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete announcement']);
    }
}

public function admin_send_mass_notification()
{
    header('Content-Type: application/json');
    $this->ensureSession();
    $this->requireAdmin();
    
    $this->call->model('UsersModel');
    
    $message = $this->io->post('message');
    $type = $this->io->post('type') ?? 'announcement';
    
    $count = $this->UsersModel->send_mass_notification($message, $type);
    
    echo json_encode(['success' => true, 'message' => "Notification sent to $count users"]);
}

public function admin_send_warning($user_id)
{
    header('Content-Type: application/json');
    $this->ensureSession();
    $this->requireAdmin();
    
    $this->call->model('UsersModel');
    
    $message = $this->io->post('message');
    
    $notification_data = [
        'user_id' => $user_id,
        'actor_id' => $_SESSION['user']['id'],
        'post_id' => null,
        'comment_id' => null,
        'type' => 'admin_warning',
        'message' => 'Warning: ' . $message,
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    if ($this->UsersModel->create_notification($notification_data)) {
        echo json_encode(['success' => true, 'message' => 'Warning sent']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to send warning']);
    }
}

public function admin_analytics_data()
{
    header('Content-Type: application/json');
    $this->ensureSession();
    $this->requireAdmin();
    
    try {
        $this->call->model('UsersModel');
        
        // Get counts using table method instead of raw SQL
        $totalUsers = $this->UsersModel->db->table('users')->select_count('*', 'count')->get()['count'] ?? 0;
        $totalPosts = $this->UsersModel->db->table('posts')->select_count('*', 'count')->get()['count'] ?? 0;
        
        // Active users today (posted or commented today)
        $activeUsersTodayResult = $this->UsersModel->db->raw("
            SELECT COUNT(DISTINCT user_id) as count 
            FROM posts 
            WHERE DATE(created_at) = CURDATE()
        ")->fetch_assoc();
        $activeUsersToday = $activeUsersTodayResult['count'] ?? 0;
        
        // New users this week
        $newUsersWeekResult = $this->UsersModel->db->raw("
            SELECT COUNT(*) as count FROM users 
            WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
        ")->fetch_assoc();
        $newUsersWeek = $newUsersWeekResult['count'] ?? 0;
        
        // Posts today
        $postsTodayResult = $this->UsersModel->db->raw("
            SELECT COUNT(*) as count FROM posts 
            WHERE DATE(created_at) = CURDATE()
        ")->fetch_assoc();
        $postsToday = $postsTodayResult['count'] ?? 0;
        
        // Comments today
        $commentsTodayResult = $this->UsersModel->db->raw("
            SELECT COUNT(*) as count FROM comments 
            WHERE DATE(created_at) = CURDATE()
        ")->fetch_assoc();
        $commentsToday = $commentsTodayResult['count'] ?? 0;
        
        // Reports filed today
        $reportsTodayResult = $this->UsersModel->db->raw("
            SELECT COUNT(*) as count FROM flagged_content 
            WHERE DATE(created_at) = CURDATE()
        ")->fetch_assoc();
        $reportsToday = $reportsTodayResult['count'] ?? 0;
        
        // Accounts under review (pending flagged content)
        $accountsReviewResult = $this->UsersModel->db->raw("
            SELECT COUNT(DISTINCT user_id) as count 
            FROM flagged_content 
            WHERE status = 'pending'
        ")->fetch_assoc();
        $accountsReview = $accountsReviewResult['count'] ?? 0;
        
        // Banned users
        $bannedUsersResult = $this->UsersModel->db->raw("
            SELECT COUNT(*) as count FROM users 
            WHERE status = 'banned'
        ")->fetch_assoc();
        $bannedUsers = $bannedUsersResult['count'] ?? 0;
        
        // Posts per day (last 7 days) for graph
        $postsPerDay = [0, 0, 0, 0, 0, 0, 0];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $result = $this->UsersModel->db->raw("
                SELECT COUNT(*) as count FROM posts 
                WHERE DATE(created_at) = '$date'
            ")->fetch_assoc();
            $postsPerDay[6 - $i] = intval($result['count'] ?? 0);
        }
        
        // Comments per day (last 7 days) for graph
        $commentsPerDay = [0, 0, 0, 0, 0, 0, 0];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $result = $this->UsersModel->db->raw("
                SELECT COUNT(*) as count FROM comments 
                WHERE DATE(created_at) = '$date'
            ")->fetch_assoc();
            $commentsPerDay[6 - $i] = intval($result['count'] ?? 0);
        }
        
        // User growth (last 6 months) for graph
        $growthData = [0, 0, 0, 0, 0, 0];
        $totalCount = 0;
        for ($i = 5; $i >= 0; $i--) {
            $month = date('Y-m', strtotime("-$i months"));
            $result = $this->UsersModel->db->raw("
                SELECT COUNT(*) as count FROM users 
                WHERE DATE_FORMAT(created_at, '%Y-%m') <= '$month'
            ")->fetch_assoc();
            $growthData[5 - $i] = intval($result['count'] ?? 0);
        }
        
        $reportedUsers = [];
        $trending = [];
        $dau = [];
        $mau = [];
        
        echo json_encode([
            'success' => true,
            // Platform Overview KPIs
            'totalUsers' => intval($totalUsers),
            'activeUsersToday' => intval($activeUsersToday),
            'newUsersWeek' => intval($newUsersWeek),
            'totalPosts' => intval($totalPosts),
            'postsToday' => intval($postsToday),
            'commentsToday' => intval($commentsToday),
            'reportsToday' => intval($reportsToday),
            'accountsReview' => intval($accountsReview),
            'bannedUsers' => intval($bannedUsers),
            // Charts Data
            'postsPerDay' => $postsPerDay,
            'commentsPerDay' => $commentsPerDay,
            'growthData' => $growthData,
            'trending' => $trending,
            'reportedUsers' => $reportedUsers
        ]);
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
}

public function admin_export_data()
{
    $this->ensureSession();
    $this->requireAdmin();
    
    $this->call->model('UsersModel');
    
    // Get selected data only (no passwords, sensitive info)
    $usersResult = $this->UsersModel->db->raw("
        SELECT id, username, email, role, status, created_at 
        FROM users 
        ORDER BY created_at DESC
    ")->fetch_all(MYSQLI_ASSOC);
    
    $postsResult = $this->UsersModel->db->raw("
        SELECT p.post_id, p.user_id, u.username, 
               SUBSTRING(p.content, 1, 100) as content_preview,
               p.category_id, p.created_at,
               (SELECT COUNT(*) FROM likes WHERE post_id = p.post_id) as likes_count,
               (SELECT COUNT(*) FROM comments WHERE post_id = p.post_id) as comments_count
        FROM posts p
        LEFT JOIN users u ON p.user_id = u.id
        ORDER BY p.created_at DESC
    ")->fetch_all(MYSQLI_ASSOC);
    
    $flaggedResult = $this->UsersModel->db->raw("
        SELECT fc.flag_id, fc.post_id, fc.user_id, u.username,
               fc.flag_type, fc.status, fc.created_at, fc.reviewed_at
        FROM flagged_content fc
        LEFT JOIN users u ON fc.user_id = u.id
        ORDER BY fc.created_at DESC
    ")->fetch_all(MYSQLI_ASSOC);
    
    // Create CSV
    $filename = 'analytics_report_' . date('Y-m-d_His') . '.csv';
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    $output = fopen('php://output', 'w');
    
    // Add BOM for Excel UTF-8 support
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    
    // Summary section
    fputcsv($output, ['BLOGFLOW ANALYTICS REPORT']);
    fputcsv($output, ['Generated on: ' . date('Y-m-d H:i:s')]);
    fputcsv($output, ['Generated by: ' . $_SESSION['user']['username']]);
    fputcsv($output, []);
    
    // Users section
    fputcsv($output, ['=== USERS SUMMARY ===']);
    fputcsv($output, ['Total Users: ' . count($usersResult)]);
    fputcsv($output, []);
    fputcsv($output, ['ID', 'Username', 'Email', 'Role', 'Status', 'Joined Date']);
    foreach ($usersResult as $user) {
        fputcsv($output, [
            $user['id'],
            $user['username'],
            $user['email'],
            $user['role'],
            $user['status'],
            $user['created_at']
        ]);
    }
    
    fputcsv($output, []);
    fputcsv($output, []);
    
    // Posts section
    fputcsv($output, ['=== POSTS SUMMARY ===']);
    fputcsv($output, ['Total Posts: ' . count($postsResult)]);
    fputcsv($output, []);
    fputcsv($output, ['Post ID', 'User ID', 'Username', 'Content Preview', 'Category', 'Likes', 'Comments', 'Posted Date']);
    foreach ($postsResult as $post) {
        fputcsv($output, [
            $post['post_id'],
            $post['user_id'],
            $post['username'],
            strip_tags($post['content_preview']),
            $post['category_id'],
            $post['likes_count'],
            $post['comments_count'],
            $post['created_at']
        ]);
    }
    
    fputcsv($output, []);
    fputcsv($output, []);
    
    // Flagged content section
    fputcsv($output, ['=== FLAGGED CONTENT SUMMARY ===']);
    fputcsv($output, ['Total Flagged: ' . count($flaggedResult)]);
    fputcsv($output, []);
    fputcsv($output, ['Flag ID', 'Post ID', 'User ID', 'Username', 'Violation Type', 'Status', 'Reported Date', 'Reviewed Date']);
    foreach ($flaggedResult as $flag) {
        fputcsv($output, [
            $flag['flag_id'],
            $flag['post_id'],
            $flag['user_id'],
            $flag['username'],
            $flag['flag_type'],
            $flag['status'],
            $flag['created_at'],
            $flag['reviewed_at'] ?? 'Not reviewed'
        ]);
    }
    
    fclose($output);
    exit;
}

}
