<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');
?>

<!-- Custom Confirmation Modal -->
<div id="confirm-modal" class="custom-modal">
    <div class="modal-content">
        <div class="modal-header" id="modal-title">Confirm Action</div>
        <div class="modal-body" id="modal-message">Are you sure?</div>
        <div class="modal-actions">
            <button class="modal-btn secondary" id="modal-cancel-btn" onclick="closeConfirmModal()">No</button>
            <button class="modal-btn primary" id="modal-confirm-btn" onclick="confirmModalAction()">Yes</button>
        </div>
    </div>
</div>

<style>
/* --- Custom Modal --- */
.custom-modal {
  display: none;
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.7);
  backdrop-filter: blur(4px);
  z-index: 10000;
  align-items: center;
  justify-content: center;
}

.custom-modal.active {
  display: flex;
}

.modal-content {
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: 20px;
  padding: 2rem;
  max-width: 400px;
  width: 90%;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
  animation: modalSlideIn 0.3s ease;
}

@keyframes modalSlideIn {
  from {
    opacity: 0;
    transform: translateY(-20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.modal-header {
  font-size: 1.3rem;
  font-weight: 700;
  color: var(--text-primary);
  margin-bottom: 1rem;
}

.modal-body {
  color: var(--text-secondary);
  margin-bottom: 1.5rem;
  line-height: 1.6;
}

.modal-actions {
  display: flex;
  gap: 1rem;
  justify-content: flex-end;
}

.modal-btn {
  padding: 0.6rem 1.5rem;
  border-radius: 12px;
  border: none;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
  font-size: 0.95rem;
}

.modal-btn.primary {
  background: var(--accent);
  color: white;
}

.modal-btn.primary:hover {
  background: var(--accent-hover);
  transform: translateY(-1px);
}

.modal-btn.secondary {
  background: var(--bg-secondary);
  color: var(--text-primary);
  border: 1px solid var(--border);
}

.modal-btn.secondary:hover {
  background: var(--bg-primary);
}

/* Report Modal Specific Styles */
.report-options {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
  margin-top: 1rem;
}

.report-option {
  padding: 0.75rem 1rem;
  background: var(--bg-secondary);
  border: 1px solid var(--border);
  border-radius: 12px;
  cursor: pointer;
  transition: all 0.2s;
  color: var(--text-primary);
  text-align: left;
}

.report-option:hover {
  background: var(--bg-primary);
  border-color: var(--accent);
  transform: translateX(4px);
}

.report-option.selected {
  background: var(--accent);
  color: white;
  border-color: var(--accent);
}
</style>

<!-- Report Post Modal -->
<div id="report-modal" class="custom-modal">
    <div class="modal-content">
        <div class="modal-header">Report Post</div>
        <div class="modal-body">Why are you reporting this post?</div>
        <div class="report-options" id="report-options">
            <div class="report-option" data-reason="Spam" onclick="selectReportReason(this)">
                <strong>Spam</strong>
            </div>
            <div class="report-option" data-reason="Inappropriate content" onclick="selectReportReason(this)">
                <strong>Inappropriate content</strong>
            </div>
            <div class="report-option" data-reason="Harassment" onclick="selectReportReason(this)">
                <strong>Harassment</strong>
            </div>
            <div class="report-option" data-reason="False information" onclick="selectReportReason(this)">
                <strong>False information</strong>
            </div>
            <div class="report-option" data-reason="Other" onclick="selectReportReason(this)">
                <strong>Other</strong>
            </div>
        </div>
        <div class="modal-actions" style="margin-top: 1.5rem;">
            <button class="modal-btn secondary" onclick="closeReportModal()">Cancel</button>
            <button class="modal-btn primary" id="report-submit-btn" onclick="submitReport()" disabled>Submit</button>
        </div>
    </div>
</div>

<script>
// Global modal state
let modalCallback = null;

function showConfirmModal(title, message, callback, confirmText = 'Yes', cancelText = 'No') {
    document.getElementById('modal-title').textContent = title;
    document.getElementById('modal-message').textContent = message;
    document.getElementById('modal-confirm-btn').textContent = confirmText;
    
    const cancelBtn = document.getElementById('modal-cancel-btn');
    if (cancelText === '' || cancelText === null) {
        cancelBtn.style.display = 'none';
    } else {
        cancelBtn.style.display = 'block';
        cancelBtn.textContent = cancelText;
    }
    
    modalCallback = callback;
    document.getElementById('confirm-modal').classList.add('active');
}

function closeConfirmModal() {
    document.getElementById('confirm-modal').classList.remove('active');
    modalCallback = null;
}

function confirmModalAction() {
    if (modalCallback) {
        modalCallback();
    }
    closeConfirmModal();
}

// Close modal when clicking outside
window.addEventListener('click', function(event) {
    const modal = document.getElementById('confirm-modal');
    if (event.target === modal) {
        closeConfirmModal();
    }
});

// Close modal with ESC key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeConfirmModal();
        closeReportModal();
    }
});

// Report Modal Functions
let selectedReportReason = null;
let reportPostId = null;

function showReportModal(postId) {
    reportPostId = postId;
    selectedReportReason = null;
    document.getElementById('report-modal').classList.add('active');
    document.getElementById('report-submit-btn').disabled = true;
    
    // Clear selections
    document.querySelectorAll('.report-option').forEach(opt => {
        opt.classList.remove('selected');
    });
}

function closeReportModal() {
    document.getElementById('report-modal').classList.remove('active');
    selectedReportReason = null;
    reportPostId = null;
}

function selectReportReason(element) {
    // Remove previous selection
    document.querySelectorAll('.report-option').forEach(opt => {
        opt.classList.remove('selected');
    });
    
    // Add selection to clicked element
    element.classList.add('selected');
    selectedReportReason = element.getAttribute('data-reason');
    
    // Enable submit button
    document.getElementById('report-submit-btn').disabled = false;
}

function submitReport() {
    if (!selectedReportReason || !reportPostId) return;
    
    // Submit report to server
    fetch('/posts/report', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'post_id=' + reportPostId + '&reason=' + encodeURIComponent(selectedReportReason)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showConfirmModal(
                'Report Submitted',
                'Thank you for your report. Our moderation team will review this post for: ' + selectedReportReason,
                function() {},
                'OK',
                ''
            );
        }
    })
    .catch(error => {
        console.error('Error submitting report:', error);
    });
    
    closeReportModal();
}

// Close report modal when clicking outside
window.addEventListener('click', function(event) {
    const reportModal = document.getElementById('report-modal');
    if (event.target === reportModal) {
        closeReportModal();
    }
});
</script>
