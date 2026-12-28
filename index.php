<?php
session_start();
function h($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
$fields = ['full_name','email','phone','dob','gender','course','qualification','address','city','state','pincode','message'];
$data = array_fill_keys($fields, '');
$errors = [];
$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  foreach ($fields as $f) $data[$f] = trim($_POST[$f] ?? '');
  if ($data['full_name']==='') $errors[]='Full name is required.';
  if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[]='Enter a valid email address.';
  if (!preg_match('/^[0-9+\-\s]{10,15}$/',$data['phone'])) $errors[]='Enter a valid mobile number.';
  if ($data['dob']==='') $errors[]='Date of birth is required.';
  if (!in_array($data['gender'],['Female','Male','Other','Prefer not to say'],true)) $errors[]='Select a gender option.';
  if ($data['course']==='') $errors[]='Select a programme.';
  if ($data['qualification']==='') $errors[]='Highest qualification is required.';
  if ($data['address']==='' || $data['city']==='' || $data['state']==='') $errors[]='Complete your address, city and state.';
  if (!preg_match('/^[0-9]{5,6}$/',$data['pincode'])) $errors[]='Enter a valid 5 or 6 digit postal code.';
  if (empty($_POST['declaration'])) $errors[]='Please accept the declaration.';
  if (!$errors) {
    $_SESSION['last_application'] = $data;
    $_SESSION['application_id'] = 'APP-'.date('ymd').'-'.strtoupper(bin2hex(random_bytes(3)));
    header('Location: index.php?success=1'); exit;
  }
}
if (isset($_GET['success']) && isset($_SESSION['last_application'])) {
  $data = $_SESSION['last_application']; $success = true;
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="description" content="Professional online application and registration portal">
<title>ApplyNow | Registration Portal</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
<header class="topbar">
  <a class="brand" href="index.php"><span class="brand-icon">A</span> apply<span>now</span></a>
  <div class="secure"><i></i> Secure registration portal</div>
</header>
<main class="wrap">
  <section class="hero">
    <div><div class="eyebrow"><i></i> APPLICATIONS ARE OPEN</div>
      <h1>Your next chapter<br><em>starts here.</em></h1>
      <p>Complete the registration form to submit your application. Your details will be displayed in a clear application summary after successful submission.</p>
      <div class="hero-tags"><span>✓ Simple online process</span><span>✓ Instant application summary</span></div>
    </div>
    <div class="hero-visual" aria-hidden="true"><div class="orbit o1"></div><div class="orbit o2"></div>
      <div class="paper"><div class="paper-head"><b>A</b><small>APPLICATION FORM</small></div><div class="skeleton"></div><div class="skeleton short"></div><div class="skeleton mid"></div><div class="paper-check">✓</div><strong>Your future<br>starts with a step.</strong></div>
      <span class="spark">✳</span><span class="spark two">✦</span>
    </div>
  </section>

  <?php if ($success): ?>
  <section class="panel result-panel" id="summary">
    <div class="success-head"><div class="success-mark">✓</div><div><div class="eyebrow green">SUBMISSION SUCCESSFUL</div><h2>Application received!</h2><p>Your information has been submitted successfully. Keep your reference ID for future communication.</p></div></div>
    <div class="reference"><div><small>APPLICATION REFERENCE</small><strong id="refId"><?=h($_SESSION['application_id'])?></strong></div><button type="button" class="btn btn-outline" id="copyRef">Copy ID</button></div>
    <div class="summary-heading"><h3>Applicant information</h3><span>Submission summary</span></div>
    <div class="summary-grid">
    <?php $labels=['full_name'=>'Full name','email'=>'Email address','phone'=>'Mobile number','dob'=>'Date of birth','gender'=>'Gender','course'=>'Programme','qualification'=>'Highest qualification','address'=>'Address','city'=>'City','state'=>'State','pincode'=>'Postal code','message'=>'Additional information'];
    foreach($labels as $key=>$label): if($data[$key]!==''): ?>
      <div class="summary-item <?=in_array($key,['address','message'])?'wide':''?>"><small><?=h($label)?></small><strong><?=nl2br(h($data[$key]))?></strong></div>
    <?php endif; endforeach; ?>
    </div>
    <div class="actions"><button class="btn btn-primary" onclick="window.print()">Print application ↗</button><a class="btn btn-outline" href="index.php?new=1">＋ New application</a></div>
    <p class="disclaimer">Demo note: this version displays the submitted details using a PHP session. Connect a database to store applications permanently.</p>
  </section>
  <?php else: ?>
  <?php if(isset($_GET['new'])) unset($_SESSION['last_application'],$_SESSION['application_id']); ?>
  <section class="panel">
    <div class="panel-heading"><div><div class="eyebrow">REGISTRATION FORM</div><h2>Applicant details</h2><p>Complete all required fields to continue.</p></div><div class="step">01 <span>/ YOUR DETAILS</span></div></div>
    <?php if($errors): ?><div class="error-box"><b>Please correct the following:</b><ul><?php foreach($errors as $er): ?><li><?=h($er)?></li><?php endforeach;?></ul></div><?php endif;?>
    <form id="registrationForm" method="post" novalidate>
      <div class="section-title"><b>01</b><div><h3>Personal information</h3><p>Tell us a little about yourself.</p></div></div>
      <div class="grid">
        <div class="field full"><label for="full_name">Full name <sup>*</sup></label><input id="full_name" name="full_name" value="<?=h($data['full_name'])?>" placeholder="Enter your full name" required><small class="error"></small></div>
        <div class="field"><label for="email">Email address <sup>*</sup></label><input id="email" name="email" type="email" value="<?=h($data['email'])?>" placeholder="you@example.com" required><small class="error"></small></div>
        <div class="field"><label for="phone">Mobile number <sup>*</sup></label><input id="phone" name="phone" type="tel" value="<?=h($data['phone'])?>" placeholder="+91 98765 43210" required><small class="error"></small></div>
        <div class="field"><label for="dob">Date of birth <sup>*</sup></label><input id="dob" name="dob" type="date" value="<?=h($data['dob'])?>" required><small class="error"></small></div>
        <div class="field"><label for="gender">Gender <sup>*</sup></label><select id="gender" name="gender" required><option value="">Select an option</option><?php foreach(['Female','Male','Other','Prefer not to say'] as $v):?><option value="<?=h($v)?>" <?=$data['gender']===$v?'selected':''?>><?=h($v)?></option><?php endforeach;?></select><small class="error"></small></div>
      </div>
      <div class="section-title spaced"><b>02</b><div><h3>Academic preferences</h3><p>Select the programme you are interested in.</p></div></div>
      <div class="grid">
        <div class="field"><label for="course">Programme applying for <sup>*</sup></label><select id="course" name="course" required><option value="">Choose a programme</option><?php foreach(['Computer Science','Information Science','Electronics & Communication','Mechanical Engineering','Business Administration','Other'] as $v):?><option value="<?=h($v)?>" <?=$data['course']===$v?'selected':''?>><?=h($v)?></option><?php endforeach;?></select><small class="error"></small></div>
        <div class="field"><label for="qualification">Highest qualification <sup>*</sup></label><input id="qualification" name="qualification" value="<?=h($data['qualification'])?>" placeholder="e.g. PUC / 12th / Diploma" required><small class="error"></small></div>
      </div>
      <div class="section-title spaced"><b>03</b><div><h3>Contact address</h3><p>Provide your current contact address.</p></div></div>
      <div class="grid">
        <div class="field full"><label for="address">Address <sup>*</sup></label><textarea id="address" name="address" rows="2" placeholder="House number, street and area" required><?=h($data['address'])?></textarea><small class="error"></small></div>
        <div class="field"><label for="city">City <sup>*</sup></label><input id="city" name="city" value="<?=h($data['city'])?>" placeholder="Your city" required><small class="error"></small></div>
        <div class="field"><label for="state">State <sup>*</sup></label><input id="state" name="state" value="<?=h($data['state'])?>" placeholder="Your state" required><small class="error"></small></div>
        <div class="field"><label for="pincode">Postal code <sup>*</sup></label><input id="pincode" name="pincode" inputmode="numeric" maxlength="6" value="<?=h($data['pincode'])?>" placeholder="6-digit postal code" required><small class="error"></small></div>
        <div class="field full"><label for="message">Additional information <span class="optional">OPTIONAL</span></label><textarea id="message" name="message" rows="3" placeholder="Any additional details you would like to share"><?=h($data['message'])?></textarea></div>
      </div>
      <label class="declaration"><input type="checkbox" name="declaration" value="1"><span class="fake-check"></span><span>I confirm that the information provided is accurate and complete to the best of my knowledge. <sup>*</sup></span></label>
      <div class="form-bottom"><span>▣ &nbsp;Your information is handled securely.</span><button class="btn btn-primary submit" type="submit">Submit application <b>→</b></button></div>
    </form>
  </section>
  <?php endif;?>
  <footer><span>© <?=date('Y')?> ApplyNow Portal</span><span>Professional online application experience</span></footer>
</main>
<script src="assets/app.js"></script>
</body></html>
