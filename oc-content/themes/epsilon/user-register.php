<!DOCTYPE html
  PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
  "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"
      dir="<?php echo eps_language_dir(); ?>"
      lang="<?php echo str_replace('_', '-', osc_current_user_locale()); ?>">
<head>
  <?php osc_current_web_theme_path('head.php'); ?>
  <style>
  /* Ensure all input boxes stretch full width inside their container */
  .input-box input[type="text"],
  .input-box input[type="tel"],
  .input-box input[type="password"],
  .input-box select {
    width: 100%;
    padding: 12px 14px;
    font-size: 15px;
    box-sizing: border-box;
  }

  /* Fix for intl-tel-input width */
  .intl-tel-input {
    display: block;
    width: 100%;
  }

  .intl-tel-input input {
    width: 100% !important;
  }

  /* Improve spacing on mobile */
  @media (max-width: 600px) {
    .container {
      padding: 15px;
    }

    .box {
      padding: 15px;
    }

    .input-box {
      margin-bottom: 16px;
    }
  }
</style>
<style>
  /* Force full width for intl-tel-input wrapper */
  .intl-tel-input,
  .intl-tel-input.separate-dial-code {
    width: 100% !important;
  }

  /* Also force the inner input to match parent */
  .intl-tel-input input {
    width: 100% !important;
    box-sizing: border-box;
  }

  /* Prevent padding or width from being clipped by inline styles */
  .intl-tel-input .selected-flag {
    height: 100%;
  }
</style>

  <meta name="robots" content="noindex, nofollow" />
  <meta name="googlebot" content="noindex, nofollow" />
  <script type="text/javascript"
          src="<?php echo osc_current_web_theme_js_url('jquery.validate.min.js'); ?>">
  </script>
    <!-- intl-tel-input CSS/JS for flag picker + full-country support -->
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/intl-tel-input@17/build/css/intlTelInput.css"
  />
  <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@17/build/js/intlTelInput.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@17/build/js/utils.js"></script>

</head>
<?php
  // Fetch all categories
  $categories = Category::newInstance()->findRootCategories();

  // ——— INSERT THIS: hard-code Ethiopia and preload its regions ———
  $defaultCountry = 'ET';
  $regions        = Region::newInstance()->findByCountry($defaultCountry);
  $cities         = array();  // will be filled by JS when a region is picked
  // ————————————————————————————————————————————————————————————
?>

<body id="body-user-register" class="pre-account register">
  <?php UserForm::js_validation(); ?>
  

  <?php osc_current_web_theme_path('header.php'); ?>

  <section class="container">
    <div class="box">
      <h1><?php _e('Create a new account', 'epsilon'); ?></h1>

      <!-- Social login buttons -->
      <?php if (function_exists('fl_call_after_install')
             || function_exists('ggl_login_link')
             || function_exists('fjl_login_button')) { ?>
        <div class="social">
          <?php if (function_exists('fl_call_after_install')) { ?>
            <a class="facebook"
               href="<?php echo facebook_login_link(); ?>"
               title="<?php echo osc_esc_html(__('Connect with Facebook','epsilon')); ?>">
              <i class="fab fa-facebook-square"></i>
              <span><?php _e('Continue with Facebook','epsilon'); ?></span>
            </a>
          <?php } ?>
          <?php if (function_exists('ggl_login_link')) { ?>
            <a class="google"
               href="<?php echo ggl_login_link(); ?>"
               title="<?php echo osc_esc_html(__('Connect with Google','epsilon')); ?>">
              <i class="fab fa-google"></i>
              <span><?php _e('Continue with Google','epsilon'); ?></span>
            </a>
          <?php } ?>
          <?php if (function_exists('fjl_login_button')) { ?>
            <a target="_top" href="javascript:void(0);"
               class="facebook fl-button fjl-button"
               onclick="fjlCheckLoginState();"
               title="<?php echo osc_esc_html(__('Connect with Facebook','epsilon')); ?>">
              <i class="fab fa-facebook-square"></i>
              <span><?php _e('Continue with Facebook','epsilon'); ?></span>
            </a>
          <?php } ?>
        </div>
      <?php } ?>

      <a class="alt-action"
         href="<?php echo osc_user_login_url(); ?>">
        <?php _e('Already have an account? Log in','epsilon'); ?> &#8594;
      </a>

      <form name="register" id="register"
      action="<?php echo osc_base_url(true); ?>" method="post">
  <input type="hidden" name="page"  value="register" />
  <input type="hidden" name="action" value="register_post" />

  <!-- Registration method toggle -->
  <div class="row">
    <div class="input-box">
      <label><?php _e('Choose registration method', 'epsilon'); ?></label>
      <div>
        <label>
          <input type="radio" name="s_method" value="1" checked />
          <?php _e('Register with Phone', 'epsilon'); ?>
        </label>
        &nbsp;&nbsp;
        <label>
          <input type="radio" name="s_method" value="2" />
          <?php _e('Register with Email', 'epsilon'); ?>
        </label>
      </div>
    </div>
  </div>


        <?php osc_run_hook('user_pre_register_form'); ?>

        <ul id="error_list"></ul>

        <!-- Name field -->
        <div class="row nm">
          <div class="input-box">
            <?php UserForm::name_text(); ?>
          </div>
        </div>

        <!-- Phone field (shown when 'Register with Phone' is selected) -->
<div class="row mb method-phone">
  <div class="input-box">
    <?php UserForm::mobile_text(osc_user()); ?>
  </div>
  <div style="text-align:left;
              font-style:italic;
              font-size:12px;
              margin-top:-13px;
              margin-bottom:15px;
              color:#0178d6;">
    * <?php _e('Your phone number is private. You can change this later in your settings.','epsilon'); ?>
  </div>
</div>

<!-- Email field (shown when 'Register with Email' is selected) -->
<div class="row mb method-email" style="display:none;">
  <div class="input-box">
    <?php UserForm::email_text(osc_user()); ?>
  </div>
</div>

<!-- Hidden fallback email for phone-only users -->
<input type="hidden" name="s_email_hidden" id="s_email_hidden" value="" />


        <!-- Gender selection (no default checked, but still required) -->
        <div class="radio-group">
          <label for="category_id">
            <?php _e('Please select your gender. I am a:','epsilon'); ?>
            <span class="req">*</span>
          </label>
          <?php if (!empty($categories)) {
            foreach ($categories as $index => $category) { ?>
              <div class="radio-option"
                   style="margin-top:<?php echo ($index>0)?'8px':'0'; ?>;">
                <label class="radio-label">
                  <input type="radio"
                         name="category_id"
                         value="<?php echo $category['pk_i_id']; ?>"
                         required />
                  <span class="radio-text">
                    <?php echo $category['s_name']; ?>
                  </span>
                </label>
              </div>
          <?php }
          } else { ?>
            <p><?php _e('No categories available.','epsilon'); ?></p>
          <?php } ?>
        </div>        <!-- Hidden country = Ethiopia -->
        <input type="hidden" name="countryId" value="<?php echo $defaultCountry; ?>" />

        <!-- Region select -->
        <div class="row region">
          <label for="regionId"><?php _e('Region','epsilon'); ?> <span class="req">*</span></label>
          <div class="input-box">
            <?php
              ob_start();
              ItemForm::region_select($regions, array('fk_i_region_id' => ''));
              $html = ob_get_clean();
              // ensure it posts as regionId and is required
              echo str_replace(
                '<select ',
                '<select name="regionId" required="required" ',
                $html
              );
            ?>
          </div>
        </div>

        <!-- City select -->
        <div class="row city">
          <label for="cityId"><?php _e('City','epsilon'); ?> <span class="req">*</span></label>
          <div class="input-box">
            <?php
              ob_start();
              ItemForm::city_select($cities, array('fk_i_city_id' => ''));
              $html = ob_get_clean();
              echo str_replace(
                '<select ',
                '<select name="cityId" required="required" ',
                $html
              );
            ?>
          </div>
        </div>


        <!-- (rest of your form: communication methods, passwords, TOS, recaptcha, etc.) -->

        <div class="row p1">
          <div class="input-box">
            <?php UserForm::password_text(); ?>
            <a href="#" class="toggle-pass"
               title="<?php echo osc_esc_html(__('Show/hide password','epsilon')); ?>">
              <i class="fa fa-eye-slash"></i>
            </a>
          </div>
        </div>
        <div class="row p2">
          <div class="input-box">
            <?php UserForm::check_password_text(); ?>
            <a href="#" class="toggle-pass"
               title="<?php echo osc_esc_html(__('Show/hide password','epsilon')); ?>">
              <i class="fa fa-eye-slash"></i>
            </a>
          </div>
        </div>

        <div class="row p2">
          <div class="td-wrap d1 input-box"
               style="width:100%;font-size:11px">
            <?php _e('By creating an account, you agree to our','epsilon'); ?>
            <a href="<?php echo osc_base_url(); ?>index.php?page=page&id=23"
               target="_blank"><?php _e('Terms of Service','epsilon'); ?></a>,
            <a href="<?php echo osc_base_url(); ?>index.php?page=page&id=32"
               target="_blank"><?php _e('Privacy Policy','epsilon'); ?></a>,
            <a href="<?php echo osc_base_url(); ?>index.php?page=page&id=33"
               target="_blank"><?php _e('Cookie Use.','epsilon'); ?></a>
            <span class="req">*</span>
          </div>
        </div>

        <div class="user-reg-hook">
          <?php osc_run_hook('user_register_form'); ?>
        </div>

        <?php eps_show_recaptcha('register'); ?>

        <button type="submit" class="btn">
          <?php _e('Create account','epsilon'); ?>
        </button>
      </form>      <?php
        // Osclass’s JS to dynamically load cities when a region is selected
        eps_location_javascript();
      ?>

    </div>
  </section>
<script>
jQuery(function($){
  // 1) Placeholder mapping & hidden-email updater
  const map = {
    's_name'           : '<?php _e("Name","epsilon"); ?>',
    's_phone_mobile'   : '<?php _e("+251 9xxxxxxxx or +251 7xxxxxxxx","epsilon"); ?>',
    's_password'       : '<?php _e("Password","epsilon"); ?>',
    's_password2'      : '<?php _e("Repeat password","epsilon"); ?>',
    's_password_repeat': '<?php _e("Repeat password","epsilon"); ?>'
  };
  $.each(map, function(id, txt){
    const $el = $('#'+id);
    if($el.length) $el.attr('placeholder', txt);
  });

  function updateHiddenEmail(){
    const digits = $('#s_phone_mobile').val().replace(/\D/g,'');
    if(digits.length) {
      $('#s_email').val(digits + '@phoneonly.local');
    }
  }
  updateHiddenEmail();
  $('#s_phone_mobile').on('input blur change', updateHiddenEmail);

  // 2) Initialize intl-tel-input with non-removable dial-code
  const input = document.querySelector('#s_phone_mobile');
  const iti = window.intlTelInput(input, {
    initialCountry: 'et',
    autoHideDialCode: false,
    autoClearDialCode: false,
    separateDialCode: false,
    autoPlaceholder: 'aggressive',
    placeholderNumberType: 'MOBILE',
    utilsScript: 'https://cdn.jsdelivr.net/npm/intl-tel-input@17/build/js/utils.js'
  });

  // helper to enforce “+<dialCode> ” prefix
  function enforcePrefix() {
    const { dialCode } = iti.getSelectedCountryData();
    const prefix       = `+${dialCode} `;
    const subscriber   = input.value.replace(/^\+?[0-9]+\s*/, '');
    input.value        = prefix + subscriber;
    input.setSelectionRange(prefix.length, prefix.length);
  }
  // apply on init
  enforcePrefix();

  // 3) Country-specific placeholder
  function updatePlaceholder(){
    const data = iti.getSelectedCountryData();
    if(data.iso2 === 'et'){
      input.setAttribute('placeholder','<?php _e("+251 9xxxxxxxx or +251 7xxxxxxxx","epsilon"); ?>');
    } else if(typeof iti.getNumberPlaceholder==='function') {
      input.setAttribute('placeholder', iti.getNumberPlaceholder());
    }
  }
  updatePlaceholder();

  // block Backspace/Delete inside the prefix
  input.addEventListener('keydown', e => {
    const { dialCode } = iti.getSelectedCountryData();
    const prefix       = `+${dialCode} `;
    const pos          = input.selectionStart;
    if ((e.key === 'Backspace' && pos <= prefix.length) ||
        (e.key === 'Delete'    && pos <  prefix.length)) {
      e.preventDefault();
    }
  });

  // re-apply prefix & placeholder on country change
  input.addEventListener('countrychange', () => {
    enforcePrefix();
    updatePlaceholder();
  });

  // 4) BLOCK LETTERS: only digits, “+” and spaces
  input.addEventListener('keypress', function(e) {
    if (!/[0-9\+\ ]/.test(e.key)) e.preventDefault();
  });
  input.addEventListener('input', function() {
    this.value = this.value.replace(/[^0-9\+\ ]/g, '');
  });

  // 5) Native blur-based validity
  input.addEventListener('blur', () => {
    if(input.value.trim() && !iti.isValidNumber()){
      input.setCustomValidity('<?php _e("Enter a valid phone number.","epsilon"); ?>');
    } else {
      input.setCustomValidity('');
    }
  });

  // 6) jQuery Validate integration
  $.validator.addMethod('phoneIntl', function(value, element) {
  if ($('input[name="s_method"]:checked').val() !== '1') {
    return true; // skip validation in email mode
  }
  return iti.isValidNumber();
}, '<?php _e("Enter a valid phone number.","epsilon"); ?>');

  $('#s_phone_mobile').rules('add', {
  phoneIntl: true
});


  // ensure full-width
  const phoneInputFix = document.querySelector('#s_phone_mobile');
  if (phoneInputFix) phoneInputFix.style.width = '100%';

  // 7) Remove hidden-email rules
  $('#s_email').rules && $('#s_email').rules('remove');

  // 8) On submit: reformat phone number & clear it if email method is selected
$('#register').on('submit', function(){
  const method = $('input[name="s_method"]:checked').val();

  if (method === '1') {
    const dial     = iti.getSelectedCountryData().dialCode;
    const raw      = iti.getNumber();             // "+251912345678"
    const national = raw.slice(1 + dial.length);  // "912345678"
    input.value    = `+${dial} ${national}`;      // "+251 912345678"
    const digits   = input.value.replace(/\D/g,'');

    // Update hidden email
    $('#s_email_hidden').val(digits + '@phoneonly.local');
  } else {
  // 🔒 Step 1: Detect if only default dial code is present (e.g., "+251" or "+251 ")
  const dialCode = `+${iti.getSelectedCountryData().dialCode}`;
  const trimmedPhone = input.value.trim();

  const isDialCodeOnly = trimmedPhone === dialCode || trimmedPhone === (dialCode + ' ');

  if (isDialCodeOnly) {
    input.value = '';
  }

  // 🧼 Step 2: Fully clear all phone-related inputs and intl-tel-input residues
  $('#s_phone_mobile').val('').trigger('input').trigger('blur');
  $('input[name="s_phone_mobile"]').val('').trigger('input').trigger('blur');
  $('input[type="hidden"][name$="s_phone_mobile"]').val('').trigger('input').trigger('blur');
  $('.intl-tel-input input').val('').trigger('input').trigger('blur');
}
});

  // Step 3: Toggle registration method (phone vs email)
$('input[name="s_method"]').change(function () {
  var method = $(this).val();
  if (method === '1') {
    $('.method-phone').show();
    $('.method-email').hide();
  } else {
    $('.method-phone').hide();
    $('.method-email').show();
  }
});

// Step 3.1: Auto-generate hidden fallback email from phone number
function updateHiddenEmail() {
  const digits = $('#s_phone_mobile').val().replace(/\D/g, '');
  if (digits.length) {
    $('#s_email_hidden').val(digits + '@phoneonly.local');
  }
}
$('#s_phone_mobile').on('input change blur', updateHiddenEmail);
updateHiddenEmail();

});
</script>






  <?php osc_current_web_theme_path('footer.php'); ?>
</body>
</html>
