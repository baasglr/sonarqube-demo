# SonarCloud-opdrachten

## Leerdoelen

1. Ik kan minstens drie dingen noemen waarvoor SonarCloud gebruikt kan worden.
2. Ik gebruik SonarCloud in mijn eigen beroepsprojecten om de kwaliteit van de projecten te waarborgen.

> ⚠️ Dit project zit expres vol fouten en beveiligingslekken. Gebruik het alleen als oefenmateriaal en zet het nooit online.

## Wat is SonarCloud?

SonarCloud (tegenwoordig ook SonarQube Cloud genoemd) is een online dienst die je code automatisch controleert. Je koppelt
het aan je GitHub-repository, en bij elke wijziging zoekt SonarCloud naar:

- **Beveiligingslekken (security):** code die aanvallers kunnen misbruiken, zoals SQL-injectie of gelekte wachtwoorden.
- **Bugs (reliability):** code die waarschijnlijk niet doet wat je bedoelt.
- **Onderhoudbaarheid (maintainability):** code die lastig te lezen of aan te passen is, zoals dubbele of te complexe code.

Voor elk probleem legt SonarCloud uit waarom het een probleem is en hoe je het oplost. Zo vind je fouten voordat ze in productie komen.

## Opdrachten

> **Inleveren:** lever je antwoorden in via Teams.

### Opdracht 1

Startpunt: [security-issues in SonarCloud](https://sonarcloud.io/project/issues?id=baasglr_sonarqube-demo&impactSeverities=BLOCKER%2CHIGH%2CMEDIUM&impactSoftwareQualities=SECURITY%2CRELIABILITY&s=IMPACT_RANK&issueStatuses=OPEN%2CCONFIRMED)

Wat zijn de drie meest serieuze security-issues, wat is het gevaar en wat hebben ze met elkaar gemeen?

### Opdracht 2

Startpunt: [metingen in SonarCloud](https://sonarcloud.io/component_measures?id=baasglr_sonarqube-demo)

Welke twee bestanden hebben de meeste dubbele code en waarom is dat niet handig?

### Opdracht 3

Startpunt: [metingen in SonarCloud](https://sonarcloud.io/component_measures?id=baasglr_sonarqube-demo)

Welke drie bestanden zijn het meest complex en waarom is dat niet handig?

### Opdracht 4

Startpunt: [gratis aanmelden bij SonarCloud](https://www.sonarsource.com/products/sonarqube/cloud/signup-free/)

Log in met je GitHub-account en koppel met je team SonarCloud aan je vorige beroepsproject en je huidige beroepsproject.
Wat zijn de drie grootste issues in je vorige beroepsproject?
