<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');
/**
 * ------------------------------------------------------------------
 * LavaLust - an opensource lightweight PHP MVC Framework
 * ------------------------------------------------------------------
 *
 * MIT License
 *
 * Copyright (c) 2020 Ronald M. Marasigan
 *
 * Permission is hereby granted, free of charge, to any person obtaining a copy
 * of this software and associated documentation files (the "Software"), to deal
 * in the Software without restriction, including without limitation the rights
 * to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 * copies of the Software, and to permit persons to whom the Software is
 * furnished to do so, subject to the following conditions:
 *
 * The above copyright notice and this permission notice shall be included in
 * all copies or substantial portions of the Software.
 *
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
 * IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
 * FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
 * AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
 * LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
 * OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
 * THE SOFTWARE.
 *
 * @package LavaLust
 * @author Ronald M. Marasigan <ronald.marasigan@yahoo.com>
 * @since Version 1
 * @link https://github.com/ronmarasigan/LavaLust
 * @license https://opensource.org/licenses/MIT MIT License
 */

/*
| -------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------
| Here is where you can register web routes for your application.
|
|
*/


// Auth routes
$router->match('/', 'UserController::login', ['GET', 'POST']);
$router->match('/auth/login', 'UserController::login', ['GET', 'POST']);
$router->match('/auth/register', 'UserController::register', ['GET', 'POST']);
$router->get('/auth/logout', 'UserController::logout');
$router->get('/auth/verify', 'UserController::verify');





$router->match('/auth/verify_code', 'UserController::verify_code', ['GET', 'POST']);
$router->get('/auth/resend', 'UserController::resend_verification');

// User routes
$router->get('/users', 'UserController::index');
$router->get('/users/user-page', 'UserController::user_page');
$router->get('/users/profile', 'UserController::profile');
$router->get('/users/view/{id}', 'UserController::view_user');
$router->match('/users/update_profile', 'UserController::update_profile', ['GET', 'POST']);
$router->post('/users/get-favorite-posts', 'UserController::get_favorite_posts');

// Post routes
$router->get('/posts', 'UserController::post_page');
$router->match('/posts/create', 'UserController::create_post', ['GET', 'POST']);
$router->match('/posts/edit/{iad}', 'UserController::edit_post', ['GET', 'POST']);
$router->get('/posts/delete/{id}', 'UserController::delete_post');
$router->post('/posts/suggest-hashtags', 'UserController::suggest_hashtags');

// Category routes
$router->get('/categories', 'UserController::categories');
$router->get('/categories/filter/{category}', 'UserController::filter_by_category');

// Report routes
$router->post('/posts/report', 'UserController::report_post');

// Like routes
$router->post('/posts/{id}/like', 'UserController::toggle_like');

// Repost routes
$router->post('/posts/{id}/repost', 'UserController::toggle_repost');

// Comment routes
$router->post('/posts/{id}/comment', 'UserController::add_comment');
$router->post('/comments/{id}/delete', 'UserController::delete_comment');
$router->post('/comments/{id}/reply', 'UserController::add_reply');
$router->post('/replies/{id}/delete', 'UserController::delete_reply');

// Notification routes
$router->get('/notifications', 'UserController::notifications_page');
$router->post('/notifications/mark_read', 'UserController::mark_notification_read');

// Announcements routes (user-facing)
$router->get('/announcements', 'UserController::announcements_page');

// Guidelines
$router->get('/guidelines', 'UserController::guidelines');

// Search
$router->get('/search', 'UserController::search');

// Admin / Members pages (serve the Vue-based pages)
$router->get('/admin/members', 'UserController::admin_members_page');
$router->match('/admin/members/create', 'UserController::admin_create_member_page', ['GET', 'POST']);
$router->match('/admin/members/{id}/edit', 'UserController::admin_edit_member_page', ['GET', 'POST']);
$router->post('/admin/members/{id}/delete', 'UserController::admin_delete_member');

// Admin Moderation routes
$router->get('/admin/reports', 'UserController::admin_reports_page');
$router->post('/admin/reports/{id}/review', 'UserController::admin_review_report');
$router->get('/admin/hashtags', 'UserController::admin_hashtags_page');
$router->post('/admin/hashtags/ban', 'UserController::admin_ban_hashtag');
$router->post('/admin/hashtags/{id}/unban', 'UserController::admin_unban_hashtag');

// API routes
$router->post('/api/check-banned-hashtags', 'UserController::check_banned_hashtags');

// User Management routes
$router->post('/admin/users/{id}/ban', 'UserController::admin_ban_user');
$router->post('/admin/users/{id}/unban', 'UserController::admin_unban_user');
$router->post('/admin/users/{id}/shadow-ban', 'UserController::admin_shadow_ban_user');
$router->post('/admin/users/{id}/verify', 'UserController::admin_verify_user');

// Content Filter routes
$router->get('/admin/flagged-content', 'UserController::admin_flagged_content_page');
$router->post('/admin/flagged-content/{id}/review', 'UserController::admin_review_flagged_content');
$router->get('/admin/filter-keywords', 'UserController::admin_filter_keywords_page');
$router->post('/admin/filter-keywords/add', 'UserController::admin_add_filter_keyword');
$router->post('/admin/filter-keywords/{id}/delete', 'UserController::admin_delete_filter_keyword');
$router->post('/admin/filter-keywords/{id}/toggle', 'UserController::admin_toggle_filter_keyword');

// Announcement & Communication routes
$router->get('/admin/announcements', 'UserController::admin_announcements_page');
$router->post('/admin/announcements/create', 'UserController::admin_create_announcement');
$router->post('/admin/announcements/{id}/toggle', 'UserController::admin_toggle_announcement');
$router->post('/admin/announcements/{id}/delete', 'UserController::admin_delete_announcement');
$router->post('/admin/send-mass-notification', 'UserController::admin_send_mass_notification');
$router->post('/admin/users/{id}/send-warning', 'UserController::admin_send_warning');
$router->get('/admin/analytics-data', 'UserController::admin_analytics_data');
$router->get('/admin/export-data', 'UserController::admin_export_data');

