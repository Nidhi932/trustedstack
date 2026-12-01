<?php
$goData = [
    'is_site_url' => site_url(),
    'is_theme_url' => get_template_directory_uri(),
    'is_contact_page' => is_page_template('page-templates/contact.php'),
    'is_signup_page' => is_page_template('page-templates/signup.php'),
];
?>
<script type="application/json" id="goData">
    <?= json_encode($goData, JSON_UNESCAPED_SLASHES) ?>
</script>
<script>
    var globalObj = document.getElementById('goData');
    try {
        globalObj = JSON.parse(globalObj.innerHTML);
    } catch (e) {
        console.log(e)
    }
</script>