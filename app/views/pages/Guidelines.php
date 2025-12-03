<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Community Guidelines</title>
    * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: "Inter", "Segoe UI", Roboto, sans-serif;
    background: #0a0f1f;
    min-height: 100vh;
    padding: 30px;
    color: #d0d8ff;
}

/* Container */
.container {
    max-width: 900px;
    margin: 0 auto;
}

/* Card */
.guidelines-card {
    background: rgba(15, 20, 40, 0.7);
    backdrop-filter: blur(15px);
    padding: 40px;
    border-radius: 20px;
    border: 1px solid rgba(0, 170, 255, 0.3);
    box-shadow: 0 0 25px rgba(0, 170, 255, 0.2);
}

/* Header */
.header {
    text-align: center;
    margin-bottom: 40px;
}

.header h1 {
    color: #53b9ff;
    font-size: 38px;
    font-weight: 300;
    letter-spacing: 1px;
    text-shadow: 0 0 10px rgba(0,170,255,0.6);
}

.header p {
    font-size: 15px;
    color: #8fa6c9;
}

/* Section */
.section {
    margin-bottom: 35px;
}

.section-title {
    color: #79c9ff;
    font-size: 22px;
    font-weight: 300;
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 12px;
    text-shadow: 0 0 8px rgba(0,170,255,0.5);
}

.section-icon {
    font-size: 26px;
}

/* Text */
.section-content {
    color: #b8c7e8;
    line-height: 1.8;
    font-size: 15px;
}

/* Rules */
.rule-list {
    list-style: none;
    padding-left: 0;
    margin-top: 10px;
}

.rule-list li {
    padding: 14px 0;
    border-bottom: 1px solid rgba(0,170,255,0.15);
    display: flex;
    gap: 10px;
}

.rule-list li:last-child {
    border-bottom: none;
}

.rule-icon {
    color: #ff5b5b;
    font-size: 18px;
    flex-shrink: 0;
    filter: drop-shadow(0 0 6px rgba(255, 90, 90, 0.7));
}

/* Example Box */
.example-box {
    background: rgba(255, 179, 71, 0.1);
    padding: 15px;
    border-radius: 8px;
    border-left: 3px solid #ffb347;
    margin-top: 15px;
    box-shadow: 0 0 10px rgba(255,179,71,0.3);
}

.example-title {
    font-weight: 600;
    color: #ffc27f;
    margin-bottom: 5px;
}

.example-text {
    font-size: 14px;
    color: #e8d9c0;
}

/* Consequence Box */
.consequence-box {
    background: rgba(255, 80, 80, 0.08);
    padding: 20px;
    border-radius: 10px;
    border: 1px solid rgba(255, 80, 80, 0.4);
    margin-top: 20px;
    box-shadow: 0 0 18px rgba(255, 80, 80, 0.2);
}

.consequence-title {
    color: #ff7b7b;
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 10px;
}

/* Back Button */
.back-btn {
    display: inline-block;
    margin-top: 35px;
    padding: 12px 24px;
    background: transparent;
    border: 1px solid #53b9ff;
    color: #53b9ff;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 300;
    letter-spacing: 0.5px;
    transition: 0.2s;
    box-shadow: 0 0 10px rgba(83,185,255,0.4);
}

.back-btn:hover {
    background: #53b9ff;
    color: #0a0f1f;
    box-shadow: 0 0 15px #53b9ff;
}

.highlight {
    background: rgba(255,255,0,0.1);
    padding: 2px 6px;
    border-radius: 3px;
    color: #fff9a8;
    font-weight: 500;
}

</head>
<body>
    <?php 
    if (isset($_SESSION['user'])) {
        include 'app/views/components/Header.php'; 
    }
    ?>
    
    <div class="container">
        <div class="guidelines-card">
            <div class="header">
                <h1>📋 Community Guidelines</h1>
                <p>Creating a safe and respectful environment for everyone</p>
            </div>

            <!-- 1. Respectful Behavior -->
            <div class="section">
                <div class="section-title">
                    <span class="section-icon">🚫</span>
                    1. Respectful Behavior
                </div>
                <div class="section-content">
                    <p>We encourage open discussion, but hate speech, harassment, or discrimination will not be tolerated.</p>
                    <p style="margin-top: 15px;"><strong>You must NOT post:</strong></p>
                    <ul class="rule-list">
                        <li>
                            <i class="fas fa-times-circle rule-icon"></i>
                            <span>Insults or personal attacks</span>
                        </li>
                        <li>
                            <i class="fas fa-times-circle rule-icon"></i>
                            <span>Bullying or harassment</span>
                        </li>
                        <li>
                            <i class="fas fa-times-circle rule-icon"></i>
                            <span>Hate speech based on race, ethnicity, gender, religion, sexuality, disability, etc.</span>
                        </li>
                        <li>
                            <i class="fas fa-times-circle rule-icon"></i>
                            <span>Threats of violence or self-harm</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- 2. No Harmful or Dangerous Content -->
            <div class="section">
                <div class="section-title">
                    <span class="section-icon">⚔️</span>
                    2. No Harmful or Dangerous Content
                </div>
                <div class="section-content">
                    <p>For the safety of all users, do not post content that promotes:</p>
                    <ul class="rule-list">
                        <li>
                            <i class="fas fa-times-circle rule-icon"></i>
                            <span>Violence or physical harm</span>
                        </li>
                        <li>
                            <i class="fas fa-times-circle rule-icon"></i>
                            <span>Self-harm or suicide</span>
                        </li>
                        <li>
                            <i class="fas fa-times-circle rule-icon"></i>
                            <span>Dangerous acts or illegal activities</span>
                        </li>
                        <li>
                            <i class="fas fa-times-circle rule-icon"></i>
                            <span>Terrorism or extremist ideologies</span>
                        </li>
                    </ul>
                    <div class="example-box">
                        <div class="example-title">⚠️ Important:</div>
                        <div class="example-text">
                            If a user is in danger, notify authorities or seek help immediately.
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Protect Privacy -->
            <div class="section">
                <div class="section-title">
                    <span class="section-icon">🔒</span>
                    3. Protect Privacy
                </div>
                <div class="section-content">
                    <p>Respect your own and others' privacy.</p>
                    <p style="margin-top: 15px;"><strong>Do NOT share:</strong></p>
                    <ul class="rule-list">
                        <li>
                            <i class="fas fa-times-circle rule-icon"></i>
                            <span>Private messages without permission</span>
                        </li>
                        <li>
                            <i class="fas fa-times-circle rule-icon"></i>
                            <span>Personal information (addresses, contact numbers, IDs, passwords)</span>
                        </li>
                        <li>
                            <i class="fas fa-times-circle rule-icon"></i>
                            <span>Photos or videos of someone without consent</span>
                        </li>
                    </ul>
                    <div class="example-box">
                        <div class="example-title">ℹ️ Note:</div>
                        <div class="example-text">
                            Admins may remove content that exposes private or sensitive data.
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. No Spam or Fake Engagement -->
            <div class="section">
                <div class="section-title">
                    <span class="section-icon">🚫</span>
                    4. No Spam or Fake Engagement
                </div>
                <div class="section-content">
                    <p>To keep the feed meaningful:</p>
                    <p style="margin-top: 15px;"><strong>Avoid:</strong></p>
                    <ul class="rule-list">
                        <li>
                            <i class="fas fa-times-circle rule-icon"></i>
                            <span>Repetitive posts or comments</span>
                        </li>
                        <li>
                            <i class="fas fa-times-circle rule-icon"></i>
                            <span>Fake likes, accounts, or bots</span>
                        </li>
                        <li>
                            <i class="fas fa-times-circle rule-icon"></i>
                            <span>Misleading links or clickbait</span>
                        </li>
                        <li>
                            <i class="fas fa-times-circle rule-icon"></i>
                            <span>Advertising without permission</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- 5. Authentic and Safe Content -->
            <div class="section">
                <div class="section-title">
                    <span class="section-icon">✅</span>
                    5. Authentic and Safe Content
                </div>
                <div class="section-content">
                    <p>We encourage genuine interactions. You must not:</p>
                    <ul class="rule-list">
                        <li>
                            <i class="fas fa-times-circle rule-icon"></i>
                            <span>Impersonate another person</span>
                        </li>
                        <li>
                            <i class="fas fa-times-circle rule-icon"></i>
                            <span>Spread false information (fake news)</span>
                        </li>
                        <li>
                            <i class="fas fa-times-circle rule-icon"></i>
                            <span>Upload misleading or manipulated content intended to deceive</span>
                        </li>
                        <li>
                            <i class="fas fa-times-circle rule-icon"></i>
                            <span>Post scams, phishing attempts, or malware links</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Consequences -->
            <div class="consequence-box">
                <div class="consequence-title">⚖️ Consequences of Violations</div>
                <div class="consequence-list">
                    Depending on the severity and frequency of violations, actions may include:<br><br>
                    <strong>1st Offense:</strong> Warning notification<br>
                    <strong>2nd Offense:</strong> Content removal + 7-day restriction<br>
                    <strong>3rd Offense:</strong> 30-day suspension<br>
                    <strong>Severe Violations:</strong> Immediate permanent ban<br><br>
                    <span class="highlight">Remember:</span> Our automated system flags potentially harmful content, but all final decisions are reviewed by our moderation team.
                </div>
            </div>



            <div style="text-align: center;">
                <a href="<?= site_url('users/user-page') ?>" class="back-btn">
                    <i class="fas fa-arrow-left"></i> Back to Feed
                </a>
            </div>
        </div>
    </div>
</body>
</html>
