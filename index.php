<?php

use core_privacy\local\metadata\types\type;
require_once(__DIR__ . '/../../config.php');

require_login(); // pastikan user login

$moduleid = required_param('id', PARAM_INT); // ambil id modul H5P
$apiSenders = optional_param('targetUrl', '', PARAM_URL);

// URL asli embed.php
$embedurl = new moodle_url('/mod/hvp/embed.php', ['id' => $moduleid]);

$PAGE->set_url(new moodle_url('/local/h5pwrapper/index.php', ['id' => $moduleid, 'targetUrl' => $apiSenders]));
$PAGE->set_pagelayout('embedded');
$PAGE->set_title('H5P Wrapper');
$PAGE->set_heading('H5P Wrapper');

echo $OUTPUT->header();
?>

<iframe id="h5p-iframe" src="<?php echo $embedurl; ?>" width="100%" style="height: 100vh; border: none;" frameborder="0"
  allowfullscreen="allowfullscreen">
</iframe>

<script>
  // Tunggu sampai H5P siap
  window.addEventListener("load", function () {
    if (window.H5P && H5P.externalDispatcher) {
      console.log("✅ H5P Dispatcher Ready in wrapper");

      H5P.externalDispatcher.on("xAPI", function (event) {
        const verb = event.getVerb();
        console.log("📡 H5P Event:", verb, event);

        // Buat payload standar
        const payload = {
          type: "h5p-xapi",
          verb: verb,
          statement: event.data.statement
        };

        // Tangkap answered
        if (verb === "http://adlnet.gov/expapi/verbs/answered") {
          console.log("✍️ User menjawab soal");
          window.parent.postMessage({ ...payload, status: "answered" }, "<?php echo $apiSenders; ?>");
        }

        // Tangkap interacted
        if (verb === "http://adlnet.gov/expapi/verbs/interacted") {
          console.log("🖱️ User berinteraksi (klik/pause dsb)");
          window.parent.postMessage({ ...payload, status: "interacted" }, "<?php echo $apiSenders; ?>");
        }

        // Tangkap completed
        if (verb === "http://adlnet.gov/expapi/verbs/completed") {
          console.log("🎉 User menyelesaikan H5P!");
          window.parent.postMessage({ ...payload, status: "completed" }, "<?php echo $apiSenders; ?>");
        }
      });
    } else {
      console.warn("⚠️ H5P dispatcher tidak ditemukan di wrapper!");
    }
  });
</script>

<?php
echo $OUTPUT->footer();
