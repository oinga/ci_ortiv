<!-- Modal -->
<div class="modal" id="msgMeModal" role="dialog" aria-modal="true" aria-labelledby="msgTitle">
  <div class="modal-backdrop" aria-hidden="true"></div>
  <div class="modal-panel">
    <button class="modal-close" type="button" data-close-modal aria-label="Close">×</button>
    <h3 id="msgTitle">Message me</h3>
    <p class="sub">Leave your email and a short message. I reply to every serious request.</p>
    <?php echo form_open(base_url(), ['class' => 'subscribe_form relative']); ?>
    <!-- Render reCAPTCHA widget -->
    <?= $widgetTag ?>
    <div class="field">
      <?php echo form_label('Email:', 'email'); ?>
      <?php echo form_input(['name' => 'long_email', 'id' => 'email', 'class' => 'form-control', 'required' => 'required', 'placeholder' => 'Enter email']); ?>
    </div>
    <div class="field">
      <?php echo form_label('Message:', 'message'); ?>
      <?php echo form_textarea(['name' => 'message', 'id' => 'message', 'required' => 'required', 'rows' => '3', 'class' => 'message_me form-control', 'placeholder' => 'Write a short message']); ?>
    </div>
    <div class="modal-footer">
      <?php echo form_button(['type' => 'submit', 'class' => 'btn btn-main', 'content' => 'Send →']); ?>
      <?php echo form_close(); ?>
    </div>
  </div>
</div>