<!DOCTYPE html>
<html lang="en-US">

<head>
  <meta charset="utf-8" />
  <meta content="text/html; charset=utf-8" http-equiv="Content-Type" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />
  <meta name="generator" content="CasjaysDev" />

  <link rel="shortcut icon" href="//avatars2.githubusercontent.com/u/62282596?s=200&v=4" />

  <link href="//fonts.googleapis.com/css?family=Fira+Sans:400,700,400italic,700italic" rel="stylesheet"
    type="text/css" />
  <link
    href="//fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,400,300,600,700,800"
    rel="stylesheet" type="text/css" />

  <link rel="stylesheet" type="text/css" href="/error/css/hacker.css" />
  <link rel="stylesheet" type="text/css" href="/error/css/casjaysdev.css" />

  <link rel="stylesheet" type="text/css"
    href="//cdnjs.cloudflare.com/ajax/libs/cookieconsent2/3.0.3/cookieconsent.min.css" />
  <style>
    .cc-window.cc-banner,
    .cc-window.cc-floating {
      width: 100%;
      max-width: 100%;
      left: 0;
      right: 0;
      box-sizing: border-box;
    }
    @media screen and (min-width: 25.9375em) {
      .cc-window.cc-floating {
        bottom: 0;
        flex-direction: row;
        align-items: center;
      }
      .cc-window.cc-floating:not(.cc-theme-edgeless) {
        padding: 1em 1.8em;
      }
      .cc-window.cc-floating .cc-message {
        flex: 1;
        margin-bottom: 0;
      }
      .cc-window.cc-floating .cc-compliance {
        flex: 0 0 auto;
      }
    }
    /* Keep cookie banner button labels on one line. */
    .cc-window .cc-compliance {
      gap: 0.5rem;
      flex-wrap: wrap;
      justify-content: center;
    }
    .cc-window .cc-compliance .cc-btn {
      flex: 0 0 auto;
      white-space: nowrap;
      min-width: 6rem;
    }
  </style>

  <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css"
    integrity="sha512-1PKOgIY59xJ8Co8+NE6FZ+LOAZKjy+KY8iq0G4B3CyeY6wYHN3yt9PW0XpSriVlkMXe40PTKnXrLnZ9+fkDaog=="
    crossorigin="anonymous" />

  <script src="//cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/js/all.min.js" crossorigin="anonymous" defer>
  </script>

  <script src="/error/js/errorpages/isup.js" defer></script>
  <script src="/error/js/errorpages/homepage.js" defer></script>
  <script src="/error/js/errorpages/loaddomain.js" defer></script>
  <script src="//cdn.jsdelivr.net/npm/passprotect@1.0.0/umd/passprotect.min.js" crossorigin="anonymous" defer
    async></script>
  <title>Domain Doesn't Exist</title>
  <style>
    /* Accent colors readable on the dark background. */
    :root {
      --accent: #8ab4f8;
      --accent-warm: #ffd166;
      --accent-alt: #ff9ad5;
    }
    .text-accent {
      color: var(--accent);
    }
    .text-accent-warm {
      color: var(--accent-warm);
    }
    .text-accent-alt {
      color: var(--accent-alt);
    }
  </style>
</head>

<body>
  <br /><br />
  <div class="vh-100">
    <div class="c1">
      <h2>UMMMMM</h2>
      <br />
      This site doesn't seem to exist<br />
      <br /><br />
      <img alt="error" height="400" width="400" src="/error/images/oops.gif" />
      <br /><br /><br />
    </div>
    <div class="c5">
      <br />
      <?php
      echo "System Hostname: ", gethostname() . "<br />";
      echo "Server Name: " . $_SERVER['SERVER_NAME'] . "<br />";
      echo "IP Address: " . $_SERVER['SERVER_ADDR'] . "<br />";
      ?> <br /><br />
      Linux OsVer: <?php echo shell_exec('cat /etc/*-release'); ?><br />
      ConfigVer: <?php echo shell_exec('cat /etc/casjaysdev/updates/versions/configs.txt'); ?>
      <br /><br />
      Powered by a docker container<br />
      <br />
      <br />
    </div>
  </div>
  <!-- Begin Casjays Developments Footer -->
  <hr />
  <div class="footer footer-custom col-sm-12">
    <div class="footer vh-100">
      <div class="footer-custom">
        <br />
        <br />
        <br />
        <!-- begin legal block --->
        <div class="legal">REPLACE_COPYRIGHT_FOOTER</div>
        <!-- end legal block --->
        <!-- begin engine block --->
        <div class="text-center text-accent">
          <br />
          Made with 💜💜💜💜💜💜 by
          <br />
          <a href="//github.com/casjay" target="_blank" rel="noopener">Jason M. Hempstead (Casjay)</a>
          <br />
          This site is powered by an
          <a href="//github.com/casjay-templates/default-web-assets" target="_blank" rel="noopener">open source
          </a>theme
        </div>
        <br />
        <!-- end engine block --->
        <!-- Begin last updated -->
        <br />
        <br />
        <span class="text-accent-warm"> REPLACE_LAST_UPDATED_ON_MESSAGE </span>
        <br />
        <br />
        <br />
        <!-- End last updated -->
        <br />
        <br />
      </div>
    </div>
  </div>
  <br /><br /><br /><br /><br /><br /><br />
  <!-- Begin Casjays Developments Footer -->
</body>

</html>
