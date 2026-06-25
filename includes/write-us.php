<?php
// Support ticket POST is handled in index.php BEFORE any HTML output.
// This file only renders the modal HTML for logged-in users.
?>
<!-- Write To Us Modal (Support Ticket) -->
<div class="modal fade" id="writeUsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-india border-0">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-headset me-2"></i>Raise Support Ticket</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form method="POST" action="<?= SITE_URL ?>/index.php">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="submit_ticket">
                    <div class="mb-3">
                        <label class="form-label">Issue Category *</label>
                        <select class="form-select" name="issue_type" required>
                            <option value="">-- Select Category --</option>
                            <option value="Booking Issue">Booking Issue</option>
                            <option value="Refund Request">Refund Request</option>
                            <option value="Guide Complaint">Guide Complaint</option>
                            <option value="Payment Issue">Payment Issue</option>
                            <option value="Package Query">Package Query</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Description *</label>
                        <textarea class="form-control" name="issue_desc" rows="4" placeholder="Describe your issue in detail..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-saffron w-100">
                        <i class="fas fa-paper-plane me-2"></i>Submit Ticket
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
