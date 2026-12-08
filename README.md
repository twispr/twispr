<a href="https://github.com/twispr/twispr/issues/new?title=Deploy%20to%20production&amp;body=You%20are%20about%20to%20deploy%20to%20production.%0A%0AIt%20is%20Friday%2C%2017%3A59.%20The%20tests%20are%20somewhere.%20Probably.%0A%0APress%20%2A%2ACreate%2A%2A%20to%20ship.%20Don%27t%20change%20anything%2C%20the%20bot%20only%20reads%20the%20title.%0AYour%20postmortem%20arrives%20in%20about%20thirty%20seconds."><img src="assets/status.svg?v=0" width="100%" alt="Status of twispr/production: All systems operational. Uptime 100.00% over 0 deploys."></a>

<p align="center">
  <a href="https://github.com/twispr/twispr/issues/new?title=Deploy%20to%20production&amp;body=You%20are%20about%20to%20deploy%20to%20production.%0A%0AIt%20is%20Friday%2C%2017%3A59.%20The%20tests%20are%20somewhere.%20Probably.%0A%0APress%20%2A%2ACreate%2A%2A%20to%20ship.%20Don%27t%20change%20anything%2C%20the%20bot%20only%20reads%20the%20title.%0AYour%20postmortem%20arrives%20in%20about%20thirty%20seconds."><img src="assets/deploy.svg" width="360" alt="Deploy to production"></a>
</p>

<p align="center">
  It's Friday, 17:59. Press the button, create the issue, and GitHub Actions ships it to my production.<br>
  A bot replies with the postmortem about thirty seconds later. The status page remembers who did it.
</p>

## Recent deploys

Nobody has deployed yet. Be the first to break it.


## Who runs this production

I'm Julien, a web developer in the south of France, near Perpignan. I build with Symfony, Turbo, Stimulus, Vue and Tailwind, and I run the code side of [twini](https://agencetwini.fr), a small agency. I keep PHP 8.0 to 8.5 installed because old projects never die, and I look after my own servers.

For the record, I never deploy on Fridays. This repository is the exception.

<details>
<summary>How it works</summary>

The button opens a prefilled issue. A [GitHub Actions workflow](.github/workflows/production.yml) picks it up and runs [`bin/deploy`](bin/deploy), plain PHP 8.3 with no dependencies. It rolls the outcome, commits the new state of production, posts the postmortem and closes the issue.

The odds are fixed: shipped 38%, rolled back 27%, incident 23%, outage 10%, miracle 2%. One deploy per person every two minutes.

The status page is an SVG rebuilt on every deploy. It loads no font: each letter is a Geist Mono outline drawn once and placed with `<use>`, so it looks the same on every machine.

</details>

Say hi at coucou@agencetwini.fr.
