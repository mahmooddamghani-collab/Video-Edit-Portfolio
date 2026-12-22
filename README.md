# Video Edit Portfolio

Portfolio website for Mahmood Damghani. English is the default language, with a Persian language option.

## Preview

Open `index.html` through a local web server. The portfolio videos open from Google Drive.

## Hosting

The static website can be hosted on GitHub Pages. Enable GitHub Actions as the Pages source in repository settings, then run the Deploy website workflow.

The project request form uses `send-project.php`. GitHub Pages cannot run PHP. For email delivery, host the PHP endpoint on a PHP server with mail configured, set `PROJECT_MAIL_FROM` to a verified sender, and configure the form endpoint and CORS as needed. Test delivery before accepting requests.

Portfolio categories are based on Drive folder names and file names. The example Instagram metrics are labeled as illustrative.
