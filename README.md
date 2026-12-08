<a href="https://github.com/twispr/twispr/issues/new?title=Deploy%20to%20production&amp;body=You%27re%20about%20to%20deploy%20to%20production.%20It%27s%20Friday%2C%2017%3A59.%0A%0AClick%20%2A%2ACreate%2A%2A%20to%20ship%20it.%20Keep%20the%20title%20as%20it%20is%2C%20it%27s%20the%20only%20thing%20the%20bot%20reads.%0AYour%20postmortem%20will%20be%20posted%20here%20about%2030%20seconds%20later."><img src="assets/status.svg?v=1" width="100%" alt="Status of twispr/production: Degraded performance. Uptime 99.38% over 1 deploys."></a>

<p align="center">
  <a href="https://github.com/twispr/twispr/issues/new?title=Deploy%20to%20production&amp;body=You%27re%20about%20to%20deploy%20to%20production.%20It%27s%20Friday%2C%2017%3A59.%0A%0AClick%20%2A%2ACreate%2A%2A%20to%20ship%20it.%20Keep%20the%20title%20as%20it%20is%2C%20it%27s%20the%20only%20thing%20the%20bot%20reads.%0AYour%20postmortem%20will%20be%20posted%20here%20about%2030%20seconds%20later."><img src="assets/deploy.svg" width="360" alt="Deploy to production"></a>
</p>

<p align="center">
  Click the button, submit the issue that opens, and a GitHub Action deploys to my production.<br>
  It's always Friday 17:59 here, so expect the worst. The bot posts a postmortem on your issue about 30 seconds later.
</p>

## Recent deploys

| | Deployed by | Result | What happened |
|--:|---|---|---|
| [#1](https://github.com/twispr/twispr/issues/2) | [@twispr](https://github.com/twispr) | **ROLLED&nbsp;BACK** | CI runs PHP 8.5. The server still runs 7.4. |


## Hall of blame

| | Deployer | Downtime caused | Incidents | Deploys |
|--:|---|--:|--:|--:|
| 1 | [@twispr](https://github.com/twispr) | 9&nbsp;min | 0 | 1 |

## About me

I'm Julien, a web developer near Perpignan, in the south of France. I co-run [twini](https://agencetwini.fr), a small web agency.

<details>
<summary>How it works</summary>

The button opens a prefilled issue. A [GitHub Actions workflow](.github/workflows/production.yml) runs [`bin/deploy`](bin/deploy), plain PHP 8.3 with no dependencies. It picks an outcome, commits the new state of production, posts the postmortem and closes the issue.

Odds per deploy are 38% shipped, 27% rolled back, 23% incident, 10% outage and 2% miracle. Each person can deploy once every two minutes.

The status page is an SVG regenerated on every deploy. It doesn't load any font. Each letter is a Geist Mono outline, defined once in the file and placed with `<use>`, so it renders the same on every machine.

</details>

You can reach me at coucou@agencetwini.fr.
