<?php

use core_privacy\local\metadata\types\type;
require_once(__DIR__ . '/../../config.php');

require_login(); // pastikan user login

$moduleid = required_param('id', PARAM_INT); // ambil id modul H5P
$targeturl = get_config('local_h5pwrapper', 'targeturl');

// 🧩 Cek apakah targeturl belum diisi
if (empty($targeturl)) {
  $PAGE->set_url(new moodle_url('/local/h5pwrapper/index.php', ['id' => $moduleid]));
  $PAGE->set_title('H5P Wrapper');
  $PAGE->set_heading('H5P Wrapper');
  echo $OUTPUT->header();

  echo $OUTPUT->notification(
    '❌ Target URL belum diatur. Silakan buka halaman pengaturan plugin untuk menambahkannya.',
    'error'
  );

  // Tombol menuju pengaturan plugin
  $settingsurl = new moodle_url('/admin/settings.php', ['section' => 'local_h5pwrapper']);
  echo html_writer::link(
    $settingsurl,
    '➡️ Buka Pengaturan Plugin',
    ['class' => 'btn btn-primary']
  );

  echo $OUTPUT->footer();
  exit; // hentikan eksekusi di sini
}

// URL asli embed.php
$embedurl = new moodle_url('/mod/hvp/embed.php', ['id' => $moduleid]);

$PAGE->set_url(new moodle_url('/local/h5pwrapper/index.php', ['id' => $moduleid]));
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
    const targetUrl = "<?php echo $targeturl; ?>";
    const iframe = document.getElementById("h5p-iframe");
    console.log("Cek Target URL: ", targetUrl)
    console.log("Cek Iframe: ", iframe)

    function attachH5PListener() {
      const iframeWindow = iframe.contentWindow;
      if (!iframeWindow) return false;

      const H5P = iframeWindow.H5P;
      console.log("Cek intanceList: ", H5P.instances)
      if (H5P && H5P.instances && H5P.instances.length > 0) {
        const instance = H5P.instances[0];

        // Pastikan instance memiliki player (khusus Interactive Video)
        if (instance.video && instance.video.on) {
          console.log("✅ H5P Interactive Video player terdeteksi!");

          instance.video.on('stateChange', function (event) {
            console.log("🎬 StateChange:", event.data);
            if (event.data === 'finished') {
              console.log("🏁 Video selesai!");
              window.parent.postMessage(
                { type: "h5p-video-finished", status: "completed" },
                targetUrl
              );
            }
          });

          return true;
        } else {
          console.warn("⚠️ Tidak ada instance video yang memiliki .video.on");
        }
      }
      return false;

      // const iframeWindow = iframe.contentWindow;
      // if (iframeWindow && iframeWindow.H5P && iframeWindow.H5P.externalDispatcher) {
      //   console.log("✅ H5P Dispatcher Ready in iframe");

      //   // --- Listener Manual untuk Video Selesai ---
      //   iframeWindow.H5P.jQuery(iframeWindow).on("stateChange", function (e) {
      //     console.log("🎬 Event stateChange:", e.data);
      //     if (e.data === "finished") {
      //       console.log("🏁 Video selesai (manual listener)!");
      //       window.parent.postMessage(
      //         { type: "h5p-video-finished", status: "completed" },
      //         targetUrl
      //       );
      //     }
      //   });

      //   iframeWindow.H5P.externalDispatcher.on("xAPI", function (event) {
      //     const verb = event.getVerb();
      //     console.log("📡 H5P Event:", verb, event);

      //     const payload = {
      //       type: "h5p-xapi",
      //       verb: verb,
      //       statement: event.data.statement
      //     };

      //     if (verb === "http://adlnet.gov/expapi/verbs/answered") {
      //       window.parent.postMessage({ ...payload, status: "answered" }, targetUrl);
      //     }

      //     if (verb === "http://adlnet.gov/expapi/verbs/interacted") {
      //       window.parent.postMessage({ ...payload, status: "interacted" }, targetUrl);
      //     }

      //     if (verb === "http://adlnet.gov/expapi/verbs/completed") {
      //       window.parent.postMessage({ ...payload, status: "completed" }, targetUrl);
      //     }
      //   });

      //   return true; // ✅ Selesai
      // }

      // return false; // ❌ Belum siap
    }

    // 🕓 Coba cek setiap 500ms sampai H5P siap (maks 20 detik)
    let retry = 0;
    const maxRetry = 40;
    const interval = setInterval(() => {
      retry++;
      if (attachH5PListener()) {
        clearInterval(interval);
      } else if (retry >= maxRetry) {
        clearInterval(interval);
        console.warn("⚠️ Gagal mendeteksi H5P setelah 20 detik");
      }
    }, 500);

    // iframe.addEventListener("load", function () {
    //   // Pastikan H5P sudah ada di dalam iframe
    //   const iframeWindow = iframe.contentWindow;

    //   console.log("Cek Window H5P: ", iframeWindow.H5P, " Cek External Dispatcher: ", iframeWindow.H5P.externalDispatcher, " Cek H5P: ", iframeWindow)

    //   if (iframeWindow && iframeWindow.H5P && iframeWindow.H5P.externalDispatcher) {
    //     console.log("✅ H5P Dispatcher Ready in iframe");

    //     iframeWindow.H5P.externalDispatcher.on("xAPI", function (event) {
    //       const verb = event.getVerb();
    //       console.log("📡 H5P Event:", verb, event);

    //       const payload = {
    //         type: "h5p-xapi",
    //         verb: verb,
    //         statement: event.data.statement
    //       };

    //       if (verb === "http://adlnet.gov/expapi/verbs/answered") {
    //         window.parent.postMessage({ ...payload, status: "answered" }, targetUrl);
    //       }

    //       if (verb === "http://adlnet.gov/expapi/verbs/interacted") {
    //         window.parent.postMessage({ ...payload, status: "interacted" }, targetUrl);
    //       }

    //       if (verb === "http://adlnet.gov/expapi/verbs/completed") {
    //         window.parent.postMessage({ ...payload, status: "completed" }, targetUrl);
    //       }
    //     });
    //   } else {
    //     console.warn("⚠️ H5P dispatcher tidak ditemukan di dalam iframe!");
    //   }
    // });


    // if (window.H5P && H5P.externalDispatcher) {
    //   console.log("✅ H5P Dispatcher Ready in wrapper");

    //   H5P.externalDispatcher.on("xAPI", function (event) {
    //     const verb = event.getVerb();
    //     console.log("📡 H5P Event:", verb, event);

    //     // Buat payload standar
    //     const payload = {
    //       type: "h5p-xapi",
    //       verb: verb,
    //       statement: event.data.statement
    //     };

    //     // Tangkap answered
    //     if (verb === "http://adlnet.gov/expapi/verbs/answered") {
    //       console.log("✍️ User menjawab soal");
    //       window.parent.postMessage({ ...payload, status: "answered" }, targetUrl);
    //     }

    //     // Tangkap interacted
    //     if (verb === "http://adlnet.gov/expapi/verbs/interacted") {
    //       console.log("🖱️ User berinteraksi (klik/pause dsb)");
    //       window.parent.postMessage({ ...payload, status: "interacted" }, targetUrl);
    //     }

    //     // Tangkap completed
    //     if (verb === "http://adlnet.gov/expapi/verbs/completed") {
    //       console.log("🎉 User menyelesaikan H5P!");
    //       window.parent.postMessage({ ...payload, status: "completed" }, targetUrl);
    //     }
    //   });
    // } else {
    //   console.warn("⚠️ H5P dispatcher tidak ditemukan di wrapper!");
    // }
  });
</script>

<?php
echo $OUTPUT->footer();
