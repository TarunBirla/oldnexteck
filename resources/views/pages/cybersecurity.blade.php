<!doctype html>
<html lang="en-GB">
<head>
  @php
    $cyberFaqs = [
      ['q' => 'Is the Blind-Spot Challenge really free?', 'a' => 'Yes. The self-assessment on this page is free and does not require an account. It provides an indicative overview based on your answers, not a technical security test.'],
      ['q' => 'Does completing the challenge mean my business is secure?', 'a' => 'No. It is an educational self-assessment, not a technical audit, penetration test or guarantee. It cannot verify your systems, configurations or controls.'],
      ['q' => 'What is a cyber security assessment?', 'a' => 'It is a structured review of agreed parts of an organisation\'s security arrangements. The exact systems, methods, deliverables and limitations should be agreed in writing before work starts.'],
      ['q' => 'Can Nexteck help with Cyber Essentials?', 'a' => 'Nexteck can discuss readiness and preparation support where available. Cyber Essentials certification is awarded through an authorised certification body following the applicable assessment process.'],
      ['q' => 'Will an assessment disrupt our business?', 'a' => 'That depends on the agreed scope and testing method. Any technical testing should be authorised, planned and discussed in advance, including timing, exclusions and potential operational impact.'],
    ];
    $seo = \App\Services\SeoService::resolve('cybersecurity', [
      'title' => 'Cyber Security Consulting & Audits UK | Nexteck',
      'description' => 'Discover cyber security blind spots with Nexteck. Practical assessments, Microsoft 365 hardening, and Cyber Essentials readiness for UK, US & UAE firms.',
      'focus_keyword' => 'Cyber Security Consulting',
      'secondary_keywords' => 'Cyber Security Assessments UK, Cyber Essentials Readiness, Vulnerability Assessments, Microsoft 365 Security Consulting',
      'canonical' => \App\Services\SeoService::canonicalUrl('/cyber-security'),
      'hreflang' => true,
    ]);
    $cyberBreadcrumbs = [
      ['name' => 'Home', 'url' => '/'],
      ['name' => 'Services', 'url' => '/services'],
      ['name' => 'Cyber Security Consulting', 'url' => '/cyber-security'],
    ];
    $schemas = [
      \App\Services\SeoService::organizationSchema(),
      \App\Services\SeoService::serviceSchema('Cyber Security Consulting & Blind-Spot Assessment', 'Cyber Security Consulting', $seo['description'], '/cyber-security'),
      \App\Services\SeoService::breadcrumbSchema($cyberBreadcrumbs),
      \App\Services\SeoService::faqSchema($cyberFaqs),
    ];
  @endphp
  <x-seo.meta :seo="$seo" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="theme-color" content="#10132d">

  <!-- Google Fonts & FontAwesome -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&family=DM+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="{{ asset('css/nexteck-theme.css') }}">
  <x-seo.schema :schemas="$schemas" :custom-schema="$seo['custom_schema'] ?? null" />

  <style>
    :root {
      --ink: #10132d;
      --navy: #111936;
      --navy2: #1a2250;
      --purple: #7838d3;
      --violet: #a36cff;
      --yellow: #ffd83d;
      --paper: #f7f7fb;
      --muted: #667085;
      --line: #e7e7ef;
      --white: #fff;
      --green: #17845b;
      --radius: 22px;
      --shadow: 0 18px 55px rgba(16,19,45,.13);
    }

    html {
      scroll-behavior: smooth;
      scroll-padding-top: 84px;
    }

    .cyber-main {
      font-family: "DM Sans", Arial, sans-serif;
      color: var(--ink);
      background: #fff;
      line-height: 1.6;
    }

    .cyber-main * {
      box-sizing: border-box;
    }

    .cyber-main button,
    .cyber-main input,
    .cyber-main select,
    .cyber-main textarea {
      font: inherit;
    }

    .wrap {
      width: min(1160px, calc(100% - 40px));
      margin: auto;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 9px;
      border: 0;
      border-radius: 999px;
      padding: 14px 22px;
      font-weight: 800;
      text-decoration: none;
      cursor: pointer;
      transition: .2s transform, .2s box-shadow;
    }

    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 24px #11193622;
    }

    .btn-yellow {
      background: var(--yellow);
      color: #17152a !important;
    }

    .btn-purple {
      background: var(--purple);
      color: #fff !important;
    }

    .btn-outline {
      border: 1px solid #d9d9e7;
      background: #fff;
      color: var(--ink) !important;
    }

    .btn-small {
      padding: 10px 16px;
      font-size: 13px;
    }

    /* Hero Section */
    .hero {
      position: relative;
      overflow: hidden;
      background: radial-gradient(circle at 82% 15%, #5536a5 0, transparent 28%), linear-gradient(120deg, #10152f 0%, #151b43 55%, #292064 100%);
      color: white;
      padding: 76px 0 70px;
    }

    .hero:before {
      content: "";
      position: absolute;
      width: 520px;
      height: 520px;
      border: 1px solid #ffffff13;
      border-radius: 50%;
      right: -130px;
      top: -190px;
      box-shadow: 0 0 0 50px #ffffff08, 0 0 0 100px #ffffff05;
    }

    .hero-grid {
      position: relative;
      display: grid;
      grid-template-columns: 1.08fr .92fr;
      align-items: center;
      gap: 44px;
    }

    .eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      color: #e3d6ff;
      background: #ffffff12;
      border: 1px solid #ffffff25;
      border-radius: 999px;
      padding: 7px 12px;
      font-size: 12px;
      font-weight: 800;
      letter-spacing: .08em;
      text-transform: uppercase;
    }

    .dot {
      width: 7px;
      height: 7px;
      background: var(--yellow);
      border-radius: 50%;
      box-shadow: 0 0 0 5px #ffd83d22;
    }

    .hero h1 {
      font: 700 clamp(42px, 5.3vw, 70px)/1.02 "Space Grotesk", sans-serif;
      letter-spacing: -.055em;
      margin: 23px 0 18px;
      max-width: 680px;
      color: #FFFFFF !important;
    }

    .hero h1 span {
      color: var(--yellow) !important;
    }

    .hero p {
      color: #d5d8eb;
      font-size: 18px;
      max-width: 590px;
      margin: 0 0 27px;
    }

    .hero-actions {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
    }

    .hero-note {
      font-size: 12px !important;
      color: #b9bdd3 !important;
      margin-top: 15px !important;
    }

    .hero-art {
      position: relative;
      min-height: 420px;
      display: grid;
      place-items: center;
    }

    .orbit {
      position: absolute;
      width: min(410px, 95%);
      aspect-ratio: 1;
      border-radius: 50%;
      border: 1px solid #ffffff22;
      box-shadow: 0 0 0 35px #ffffff08, 0 0 0 70px #ffffff05;
    }

    .cow-card {
      position: relative;
      width: min(390px, 100%);
      aspect-ratio: .94;
      border-radius: 36px;
      background: linear-gradient(150deg, #b48aff, #6733bf 50%, #27165d);
      box-shadow: 0 30px 80px #0006;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 1px solid #ffffff55;
    }

    .cow-card:before {
      content: "";
      position: absolute;
      width: 290px;
      height: 290px;
      border-radius: 50%;
      background: #ffffff19;
      top: -100px;
      right: -70px;
    }

    .cow-card:after {
      content: "";
      position: absolute;
      width: 250px;
      height: 250px;
      border-radius: 50%;
      background: #1c145c33;
      bottom: -110px;
      left: -70px;
    }

    .cow-emoji {
      font-size: clamp(155px, 22vw, 240px);
      filter: drop-shadow(0 18px 14px #20104455);
      transform: rotate(-7deg);
      z-index: 1;
    }

    .cow-sticker {
      position: absolute;
      z-index: 2;
      right: 18px;
      bottom: 23px;
      background: var(--yellow);
      color: #17152a;
      padding: 12px 16px;
      border-radius: 14px;
      font-weight: 900;
      transform: rotate(-5deg);
      box-shadow: 0 10px 25px #1b123d55;
    }

    .floating-tag {
      position: absolute;
      left: -14px;
      top: 60px;
      background: #fff;
      color: var(--ink);
      padding: 13px 16px;
      border-radius: 14px;
      font-size: 13px;
      font-weight: 800;
      box-shadow: var(--shadow);
      transform: rotate(-4deg);
      z-index: 3;
    }

    .truststrip {
      background: #fff;
      border-bottom: 1px solid var(--line);
    }

    .trustgrid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 18px;
      padding: 20px 0;
    }

    .trustitem {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      color: #42465d;
      font-size: 13px;
      font-weight: 700;
    }

    .trustitem b {
      color: var(--purple);
      font-size: 19px;
    }

    .section {
      padding: 82px 0;
    }

    .section.soft {
      background: var(--paper);
    }

    .section.dark {
      background: var(--navy);
      color: white;
    }

    .sectionhead {
      text-align: center;
      max-width: 720px;
      margin: 0 auto 42px;
    }

    .kicker {
      color: var(--purple);
      font-size: 12px;
      font-weight: 900;
      letter-spacing: .13em;
      text-transform: uppercase;
    }

    .section.dark .kicker {
      color: #c5a6ff;
    }

    .section h2 {
      font: 700 clamp(30px, 4vw, 46px)/1.1 "Space Grotesk", sans-serif;
      letter-spacing: -.04em;
      margin: 12px 0;
    }

    .sectionhead p {
      color: var(--muted);
      font-size: 17px;
      margin: 14px auto 0;
    }

    .section.dark .sectionhead p {
      color: #c4c8dd;
    }

    .cards {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 18px;
    }

    .card {
      background: #fff;
      border: 1px solid var(--line);
      border-radius: var(--radius);
      padding: 25px;
      box-shadow: 0 8px 25px #10132d08;
    }

    .card-icon {
      width: 48px;
      height: 48px;
      border-radius: 15px;
      display: grid;
      place-items: center;
      background: #f0e9ff;
      color: var(--purple);
      font-size: 23px;
      margin-bottom: 17px;
    }

    .card h3 {
      font: 700 20px "Space Grotesk", sans-serif;
      margin: 0 0 8px;
      color: var(--ink);
    }

    .card p {
      color: var(--muted);
      font-size: 14px;
      margin: 0;
    }

    /* Challenge Shell */
    .challenge-shell {
      display: grid;
      grid-template-columns: .78fr 1.22fr;
      gap: 28px;
      align-items: start;
    }

    .challenge-intro {
      position: sticky;
      top: 105px;
    }

    .challenge-intro h2 {
      font: 700 38px/1.08 "Space Grotesk", sans-serif;
      letter-spacing: -.04em;
      margin: 12px 0;
      color: #FFFFFF !important;
    }

    .challenge-intro p {
      color: #c5c9dd;
    }

    .challenge-benefit {
      display: flex;
      gap: 10px;
      align-items: flex-start;
      margin: 17px 0;
      color: #e4e5f0;
      font-size: 14px;
    }

    .challenge-benefit span {
      color: var(--yellow);
      font-weight: 900;
    }

    /* Quiz Widget */
    .quiz {
      background: white;
      color: var(--ink);
      border-radius: 26px;
      padding: 28px;
      box-shadow: 0 25px 70px #0003;
    }

    .quiz-top {
      display: flex;
      justify-content: space-between;
      gap: 10px;
      align-items: center;
      margin-bottom: 14px;
    }

    .quiz-top strong {
      font: 700 15px "Space Grotesk", sans-serif;
    }

    .quiz-count {
      font-size: 12px;
      color: var(--muted);
      font-weight: 800;
    }

    .progress {
      height: 8px;
      background: #eeeef5;
      border-radius: 99px;
      overflow: hidden;
      margin-bottom: 25px;
    }

    .progress > div {
      height: 100%;
      width: 0;
      background: linear-gradient(90deg, var(--purple), #bd8dff);
      transition: width .25s;
    }

    .question-category {
      font-size: 11px;
      color: var(--purple);
      font-weight: 900;
      letter-spacing: .12em;
      text-transform: uppercase;
    }

    .question h3 {
      font: 700 24px/1.2 "Space Grotesk", sans-serif;
      margin: 9px 0 8px;
      color: var(--ink);
    }

    .question p {
      font-size: 14px;
      color: var(--muted);
      margin: 0 0 18px;
    }

    .answers {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
    }

    .answer {
      border: 1.5px solid #e2e2ed;
      background: #fff;
      border-radius: 13px;
      padding: 13px;
      text-align: left;
      font-weight: 700;
      color: #353950;
      cursor: pointer;
      transition: all 0.2s ease;
    }

    .answer:hover {
      border-color: var(--purple);
      background: #faf7ff;
    }

    .answer.selected {
      border-color: var(--purple);
      background: #f2eaff;
      color: #5523a5;
      box-shadow: inset 0 0 0 1px var(--purple);
    }

    .quiz-controls {
      display: flex;
      justify-content: space-between;
      gap: 12px;
      margin-top: 24px;
    }

    .quiz-controls button:disabled {
      opacity: .35;
      cursor: not-allowed;
      transform: none;
      box-shadow: none;
    }

    .quiz-result {
      display: none;
    }

    .quiz-result.show {
      display: block;
    }

    .result-score {
      font: 700 42px "Space Grotesk", sans-serif;
      color: var(--purple);
    }

    .result-label {
      display: inline-block;
      border-radius: 999px;
      padding: 6px 11px;
      background: #fff4ce;
      color: #6a4a00;
      font-size: 12px;
      font-weight: 900;
    }

    .result-list {
      padding-left: 19px;
      color: #4c5066;
      font-size: 14px;
    }

    .result-list li {
      margin: 8px 0;
    }

    .result-actions {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      margin-top: 20px;
    }

    .disclaimer {
      font-size: 11px;
      color: #777b8e;
      margin-top: 18px;
    }

    .steps {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
    }

    .step {
      padding: 26px;
      border-radius: 20px;
      background: #20284d;
      border: 1px solid #ffffff18;
    }

    .stepnum {
      font: 700 34px "Space Grotesk", sans-serif;
      color: var(--yellow);
    }

    .step h3 {
      font: 700 19px "Space Grotesk", sans-serif;
      margin: 8px 0;
      color: #FFFFFF !important;
    }

    .step p {
      font-size: 14px;
      color: #c5c9dd;
      margin: 0;
    }

    .servicegrid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 16px;
    }

    .service {
      display: flex;
      gap: 16px;
      background: #fff;
      border: 1px solid var(--line);
      border-radius: 18px;
      padding: 22px;
    }

    .service .card-icon {
      flex: 0 0 48px;
      margin: 0;
    }

    .service h3 {
      font: 700 18px "Space Grotesk", sans-serif;
      margin: 0 0 6px;
      color: var(--ink);
    }

    .service p {
      font-size: 14px;
      color: var(--muted);
      margin: 0;
    }

    .industries {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 14px;
    }

    .industry {
      background: #fff;
      border: 1px solid var(--line);
      border-radius: 16px;
      padding: 21px;
      text-align: center;
    }

    .industry span {
      font-size: 27px;
    }

    .industry h3 {
      font: 700 15px "Space Grotesk", sans-serif;
      margin: 8px 0 4px;
      color: var(--ink);
    }

    .industry p {
      font-size: 12px;
      color: var(--muted);
      margin: 0;
    }

    .proofgrid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 24px;
      align-items: center;
    }

    .report {
      background: #fff;
      color: var(--ink);
      border-radius: 20px;
      padding: 24px;
      box-shadow: var(--shadow);
      transform: rotate(1.5deg);
    }

    .report-head {
      display: flex;
      justify-content: space-between;
      border-bottom: 1px solid var(--line);
      padding-bottom: 15px;
    }

    .report-head strong {
      font: 700 17px "Space Grotesk", sans-serif;
    }

    .report-label {
      font-size: 10px;
      background: #f0e9ff;
      color: #632cb2;
      padding: 5px 8px;
      border-radius: 99px;
      font-weight: 900;
    }

    .report-row {
      display: flex;
      align-items: center;
      gap: 12px;
      margin: 17px 0;
      font-size: 13px;
    }

    .report-row b {
      width: 115px;
    }

    .bar {
      height: 9px;
      background: #eeeef4;
      border-radius: 99px;
      flex: 1;
      overflow: hidden;
    }

    .bar i {
      display: block;
      height: 100%;
      background: linear-gradient(90deg, #8c55db, #c49cff);
      border-radius: 99px;
    }

    .report small {
      color: var(--muted);
    }

    .proof-copy p {
      color: var(--muted);
    }

    .proof-copy ul {
      padding-left: 20px;
      color: #4f5367;
    }

    .proof-copy li {
      margin: 9px 0;
    }

    .faq {
      max-width: 850px;
      margin: auto;
    }

    .faq details {
      border-bottom: 1px solid var(--line);
      padding: 18px 0;
    }

    .faq summary {
      font-weight: 800;
      cursor: pointer;
      list-style: none;
      display: flex;
      justify-content: space-between;
      gap: 15px;
    }

    .faq summary:after {
      content: "+";
      color: var(--purple);
      font-size: 22px;
    }

    .faq details[open] summary:after {
      content: "−";
    }

    .faq details p {
      color: var(--muted);
      font-size: 14px;
      margin: 12px 0 0;
    }

    .contactgrid {
      display: grid;
      grid-template-columns: .9fr 1.1fr;
      gap: 28px;
      align-items: start;
    }

    .contact-copy h2 {
      font: 700 40px/1.08 "Space Grotesk", sans-serif;
      letter-spacing: -.04em;
      margin: 12px 0;
      color: #FFFFFF !important;
    }

    .contact-copy p {
      color: #c4c8dd;
    }

    .contact-link {
      display: flex;
      gap: 12px;
      align-items: center;
      margin: 17px 0;
      text-decoration: none;
      color: #fff;
      font-weight: 700;
    }

    .contact-link span {
      width: 39px;
      height: 39px;
      border-radius: 12px;
      background: #ffffff15;
      display: grid;
      place-items: center;
    }

    .formbox {
      background: white;
      color: var(--ink);
      border-radius: 24px;
      padding: 27px;
      box-shadow: 0 22px 65px #0003;
    }

    .formbox h3 {
      font: 700 23px "Space Grotesk", sans-serif;
      margin: 0 0 5px;
      color: var(--ink);
    }

    .formbox > p {
      font-size: 13px;
      color: var(--muted);
      margin: 0 0 20px;
    }

    .formgrid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 13px;
    }

    .field {
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .field.full {
      grid-column: 1/-1;
    }

    .field label {
      font-size: 12px;
      font-weight: 800;
      color: #41455c;
    }

    .field input,
    .field select,
    .field textarea {
      width: 100%;
      border: 1px solid #dedee9;
      border-radius: 11px;
      padding: 12px 13px;
      background: #fff;
      color: var(--ink);
      outline: none;
      font-size: 15px;
    }

    .field input:focus,
    .field select:focus,
    .field textarea:focus {
      border-color: var(--purple);
      box-shadow: 0 0 0 3px #7838d31a;
    }

    .field textarea {
      min-height: 95px;
      resize: vertical;
    }

    .consent {
      display: flex;
      gap: 9px;
      align-items: flex-start;
      font-size: 11px;
      color: #666b80;
      margin: 15px 0;
    }

    .consent input {
      margin-top: 3px;
    }

    .form-status {
      font-size: 13px;
      margin-top: 12px;
      font-weight: 700;
    }

    .form-note {
      font-size: 11px;
      color: #85899a;
      margin-top: 12px;
    }

    .mobile-cta {
      display: none;
    }

    @media (max-width: 850px) {
      .hero-grid {
        grid-template-columns: 1fr;
        gap: 20px;
      }
      .hero {
        padding: 55px 0;
      }
      .hero-art {
        min-height: 330px;
      }
      .cow-card {
        width: min(330px, 80%);
      }
      .challenge-shell {
        grid-template-columns: 1fr;
      }
      .challenge-intro {
        position: static;
      }
      .cards {
        grid-template-columns: 1fr 1fr;
      }
      .industries {
        grid-template-columns: 1fr 1fr;
      }
      .proofgrid,
      .contactgrid {
        grid-template-columns: 1fr;
      }
      .steps {
        grid-template-columns: 1fr;
      }
      .trustgrid {
        grid-template-columns: 1fr;
        gap: 8px;
      }
      .trustitem {
        justify-content: flex-start;
      }
    }

    @media (max-width: 560px) {
      .wrap {
        width: min(100% - 28px, 1160px);
      }
      .hero h1 {
        font-size: 43px;
      }
      .hero p {
        font-size: 16px;
      }
      .hero-art {
        min-height: 285px;
      }
      .cow-card {
        width: 260px;
      }
      .floating-tag {
        left: 0;
        top: 26px;
      }
      .section {
        padding: 60px 0;
      }
      .sectionhead {
        margin-bottom: 28px;
      }
      .cards,
      .servicegrid {
        grid-template-columns: 1fr;
      }
      .quiz {
        padding: 19px;
      }
      .answers {
        grid-template-columns: 1fr;
      }
      .question h3 {
        font-size: 21px;
      }
      .industries {
        gap: 9px;
      }
      .industry {
        padding: 15px 9px;
      }
      .formgrid {
        grid-template-columns: 1fr;
      }
      .field.full {
        grid-column: auto;
      }
      .formbox {
        padding: 20px;
      }
      .contact-copy h2 {
        font-size: 34px;
      }
      .mobile-cta {
        display: flex;
        position: fixed;
        z-index: 900;
        bottom: 12px;
        left: 12px;
        right: 12px;
        box-shadow: 0 8px 30px #0004;
      }
      /* Hide default floating widget on mobile when challenge mobile CTA is active to prevent overlap */
      .wp-sticky-cta {
        display: none !important;
      }
    }

    @media (prefers-reduced-motion: reduce) {
      html {
        scroll-behavior: auto;
      }
      *, *:before, *:after {
        transition: none !important;
      }
    }
  </style>
</head>
<body>
  <!-- Global Nexteck Enterprise Header -->
  @include('partials.header')

  <!-- Main Cyber Security Experience -->
  <main id="top" class="cyber-main">
    <section class="hero">
      <div class="wrap hero-grid">
        <div>
          <x-seo.breadcrumbs :items="$cyberBreadcrumbs" :dark="true" />
          <div class="eyebrow"><i class="dot"></i> Cyber security for UK SMEs</div>
          <h1>Don't be an <span>easy target.</span></h1>
          <p>Could your business be overlooking a cyber security weakness? Discover potential blind spots and get practical next steps with Nexteck.</p>
          <div class="hero-actions">
            <a class="btn btn-yellow" href="#challenge">Take the free 5-minute challenge <span>→</span></a>
            <a class="btn btn-outline" href="#services">Explore our services</a>
          </div>
          <p class="hero-note">Free self-assessment · No cost · No obligation</p>
        </div>
        <div class="hero-art" aria-label="Purple cow mascot representing the Nexteck Be Different campaign">
          <div class="orbit"></div>
          <div class="floating-tag">BE DIFFERENT. STAY SECURE.</div>
          <div class="cow-card">
            <div class="cow-emoji" role="img" aria-label="Purple cow">🐄</div>
            <div class="cow-sticker">DON'T BE AN EASY TARGET</div>
          </div>
        </div>
      </div>
    </section>

    <div class="truststrip">
      <div class="wrap trustgrid">
        <div class="trustitem"><b>✓</b> Clear, practical recommendations</div>
        <div class="trustitem"><b>✓</b> SME-focused security support</div>
        <div class="trustitem"><b>✓</b> No-obligation first step</div>
      </div>
    </div>

    <section class="section" id="why">
      <div class="wrap">
        <div class="sectionhead">
          <div class="kicker">Cyber security made practical</div>
          <h2>You don't need to be a big business to be a target.</h2>
          <p>Small and growing businesses rely on email, devices, cloud services and customer information every day. A gap in one area can create disruption, cost and loss of trust.</p>
        </div>
        <div class="cards">
          <article class="card">
            <div class="card-icon">🔐</div>
            <h3>Know who has access</h3>
            <p>Review how staff accounts, passwords, multi-factor authentication and access permissions are managed.</p>
          </article>
          <article class="card">
            <div class="card-icon">✉️</div>
            <h3>Spot suspicious messages</h3>
            <p>Understand how phishing, impersonation and unsafe email practices can put business information at risk.</p>
          </article>
          <article class="card">
            <div class="card-icon">💾</div>
            <h3>Be ready to recover</h3>
            <p>Consider whether backups are protected, tested and capable of supporting your recovery needs.</p>
          </article>
        </div>
      </div>
    </section>

    <section class="section dark" id="challenge">
      <div class="wrap challenge-shell">
        <div class="challenge-intro">
          <div class="kicker">The Nexteck Blind-Spot Challenge</div>
          <h2>How visible are your cyber security blind spots?</h2>
          <p>Answer 15 straightforward questions to receive an indicative snapshot of areas that may need attention. You don't need to be technical.</p>
          <div class="challenge-benefit"><span>✓</span><div>See where your current practices may need strengthening.</div></div>
          <div class="challenge-benefit"><span>✓</span><div>Identify answers you are unsure about.</div></div>
          <div class="challenge-benefit"><span>✓</span><div>Get practical next steps to discuss with your team.</div></div>
          <p style="font-size:12px;color:#aeb3cc;margin-top:24px">About 5 minutes · No account needed · Your answers stay in this browser unless you choose to send an enquiry.</p>
        </div>
        <div class="quiz" id="quiz" aria-live="polite">
          <div id="quizQuestions">
            <div class="quiz-top">
              <strong>SME Cyber Security Check</strong>
              <span class="quiz-count" id="quizCount">Question 1 of 15</span>
            </div>
            <div class="progress"><div id="progressBar"></div></div>
            <div class="question">
              <div class="question-category" id="qCategory">People & access</div>
              <h3 id="qTitle">Do all staff accounts use unique user accounts?</h3>
              <p id="qHelp">Individual accounts make it easier to manage access and investigate unusual activity.</p>
              <div class="answers" id="answers"></div>
            </div>
            <div class="quiz-controls">
              <button class="btn btn-outline" id="prevBtn" type="button" disabled>Back</button>
              <button class="btn btn-purple" id="nextBtn" type="button" disabled>Next question →</button>
            </div>
          </div>
          <div class="quiz-result" id="quizResult">
            <div class="kicker">Your indicative snapshot</div>
            <h2 style="font:700 30px 'Space Grotesk', sans-serif;margin:9px 0">Your next steps start here.</h2>
            <div class="result-score" id="resultScore">—</div>
            <div class="result-label" id="resultLabel">Review recommended</div>
            <p id="resultSummary" style="color:#62677b;font-size:14px"></p>
            <h3 style="font:700 17px 'Space Grotesk', sans-serif">Areas to prioritise</h3>
            <ul class="result-list" id="resultList"></ul>
            <div class="result-actions">
              <button class="btn btn-purple" type="button" id="requestReview">Discuss my results</button>
              <button class="btn btn-outline" type="button" id="restartQuiz">Retake challenge</button>
            </div>
            <p class="disclaimer">This is an educational self-assessment based only on your answers. It is not a technical audit, penetration test, certification assessment or guarantee that your business is secure. A qualified review may identify additional issues.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="section soft" id="how">
      <div class="wrap">
        <div class="sectionhead">
          <div class="kicker">A straightforward process</div>
          <h2>Understand. Prioritise. Improve.</h2>
          <p>Start with a clear picture of your needs. Nexteck can then help you consider an appropriate next step.</p>
        </div>
        <div class="steps">
          <article class="step">
            <div class="stepnum">01</div>
            <h3>Discover</h3>
            <p>Complete the free Blind-Spot Challenge or tell us about the security questions your business is facing.</p>
          </article>
          <article class="step">
            <div class="stepnum">02</div>
            <h3>Understand</h3>
            <p>Discuss your priorities and, where appropriate, agree the scope of a more detailed assessment.</p>
          </article>
          <article class="step">
            <div class="stepnum">03</div>
            <h3>Strengthen</h3>
            <p>Receive practical recommendations and decide which improvements make sense for your organisation.</p>
          </article>
        </div>
      </div>
    </section>

    <section class="section" id="services">
      <div class="wrap">
        <div class="sectionhead">
          <div class="kicker">How Nexteck can help</div>
          <h2>Cyber security support that starts with your business.</h2>
          <p>Choose the level of support that matches your systems, risks and objectives. Scope and availability are confirmed before work begins.</p>
        </div>
        <div class="servicegrid">
          <article class="service">
            <div class="card-icon">🛡️</div>
            <div>
              <h3>Cyber security assessments</h3>
              <p>Structured reviews of agreed technical and operational controls, with findings and prioritised recommendations.</p>
            </div>
          </article>
          <article class="service">
            <div class="card-icon">🔎</div>
            <div>
              <h3>Vulnerability assessments</h3>
              <p>Authorised checks of agreed systems to help identify known weaknesses. Scope, limitations and testing rules are agreed in advance.</p>
            </div>
          </article>
          <article class="service">
            <div class="card-icon">✓</div>
            <div>
              <h3>Cyber Essentials readiness</h3>
              <p>Practical guidance to help your organisation understand the Cyber Essentials requirements and prepare for assessment.</p>
            </div>
          </article>
          <article class="service">
            <div class="card-icon">☁️</div>
            <div>
              <h3>Cloud and Microsoft 365 security</h3>
              <p>Review relevant account protection, access settings and security practices across supported cloud environments.</p>
            </div>
          </article>
          <article class="service">
            <div class="card-icon">💿</div>
            <div>
              <h3>Backup and recovery reviews</h3>
              <p>Consider backup coverage, protection, restore testing and whether recovery arrangements fit business needs.</p>
            </div>
          </article>
          <article class="service">
            <div class="card-icon">🧭</div>
            <div>
              <h3>Ongoing security guidance</h3>
              <p>Discuss continuing advice and improvement support where an ongoing arrangement is appropriate.</p>
            </div>
          </article>
        </div>
        <p class="disclaimer" style="text-align:center;margin-top:20px">Service availability, technical scope, deliverables and pricing are confirmed in a written proposal. Nexteck should only advertise services and capabilities it can currently deliver.</p>
      </div>
    </section>

    <section class="section soft" id="industries">
      <div class="wrap">
        <div class="sectionhead">
          <div class="kicker">Who we support</div>
          <h2>Built around the realities of smaller organisations.</h2>
          <p>Cyber security priorities differ by sector. Start with the information, systems and services your business depends on.</p>
        </div>
        <div class="industries">
          <article class="industry">
            <span>📊</span>
            <h3>Accountancy</h3>
            <p>Financial and client records</p>
          </article>
          <article class="industry">
            <span>👥</span>
            <h3>Recruitment</h3>
            <p>Candidate and employee data</p>
          </article>
          <article class="industry">
            <span>🏠</span>
            <h3>Estate agencies</h3>
            <p>Customer and transaction details</p>
          </article>
          <article class="industry">
            <span>⚖️</span>
            <h3>Professional services</h3>
            <p>Confidential client information</p>
          </article>
        </div>
      </div>
    </section>

    <section class="section" id="report">
      <div class="wrap proofgrid">
        <div class="report" aria-label="Illustrative sample report preview">
          <div class="report-head">
            <div>
              <strong>NEXTECK</strong><br>
              <small>Illustrative security snapshot</small>
            </div>
            <span class="report-label">SAMPLE ONLY</span>
          </div>
          <p style="font:700 20px 'Space Grotesk', sans-serif;margin:18px 0 4px">Your priority areas</p>
          <small>Example layout — not a real client assessment.</small>
          <div class="report-row"><b>People & access</b><div class="bar"><i style="width:68%"></i></div><strong>Review</strong></div>
          <div class="report-row"><b>Email security</b><div class="bar"><i style="width:43%"></i></div><strong>Review</strong></div>
          <div class="report-row"><b>Backups</b><div class="bar"><i style="width:82%"></i></div><strong>Check</strong></div>
          <div class="report-row"><b>Devices</b><div class="bar"><i style="width:55%"></i></div><strong>Review</strong></div>
          <div class="report-row"><b>Preparedness</b><div class="bar"><i style="width:35%"></i></div><strong>Review</strong></div>
          <div style="background:#f4efff;border-radius:12px;padding:13px;margin-top:19px;font-size:12px">
            <b>Suggested next step</b><br>
            Validate the areas marked for review with an appropriately scoped technical assessment.
          </div>
        </div>
        <div class="proof-copy">
          <div class="kicker">Clarity, not scare tactics</div>
          <h2>Know what to work on next.</h2>
          <p>A useful security review should help you make decisions — not overwhelm you with technical jargon.</p>
          <ul>
            <li>Findings explained in plain English.</li>
            <li>Priorities organised by business impact and urgency.</li>
            <li>Practical recommendations you can discuss and plan.</li>
            <li>Clear scope, assumptions and limitations.</li>
          </ul>
          <a class="btn btn-purple" href="#contact">Ask about an assessment →</a>
        </div>
      </div>
    </section>

    <section class="section soft" id="faqs">
      <div class="wrap">
        <div class="sectionhead">
          <div class="kicker">Frequently asked questions</div>
          <h2>Good questions deserve clear answers.</h2>
        </div>
        <div class="faq">
          <details><summary>Is the Blind-Spot Challenge really free?</summary><p>Yes. The self-assessment on this page is free and does not require an account. It provides an indicative overview based on your answers, not a technical security test.</p></details>
          <details><summary>Does completing the challenge mean my business is secure?</summary><p>No. It is an educational self-assessment, not a technical audit, penetration test or guarantee. It cannot verify your systems, configurations or controls.</p></details>
          <details><summary>What is a cyber security assessment?</summary><p>It is a structured review of agreed parts of an organisation's security arrangements. The exact systems, methods, deliverables and limitations should be agreed in writing before work starts.</p></details>
          <details><summary>Can Nexteck help with Cyber Essentials?</summary><p>Nexteck can discuss readiness and preparation support where available. Cyber Essentials certification is awarded through an authorised certification body following the applicable assessment process. Certification is not guaranteed.</p></details>
          <details><summary>Will an assessment disrupt our business?</summary><p>That depends on the agreed scope and testing method. Any technical testing should be authorised, planned and discussed in advance, including timing, exclusions and potential operational impact.</p></details>
          <details><summary>How much does cyber security support cost?</summary><p>Costs depend on the organisation, systems, scope and deliverables. Contact Nexteck to discuss your needs and request a proposal before committing to work.</p></details>
          <details><summary>Do I have to buy anything after the challenge?</summary><p>No. Completing the challenge does not commit you to a purchase. You can use the suggested next steps independently or choose to discuss them with Nexteck.</p></details>
          <details><summary>How will you use my enquiry details?</summary><p>If you submit the contact form, your details are intended to be used to respond to your enquiry. Ongoing marketing should be optional and separately explained. Please review our <a href="{{ route('privacy-policy') }}" style="color:var(--purple);font-weight:700">Privacy Policy</a>.</p></details>
        </div>
      </div>
    </section>

    <section class="section dark" id="contact">
      <div class="wrap contactgrid">
        <div class="contact-copy">
          <div class="kicker">Start a conversation</div>
          <h2>Let's make cyber security clearer.</h2>
          <p>Tell Nexteck what your business needs help with. You can ask about an assessment, Cyber Essentials readiness or a specific security concern.</p>
          <a class="contact-link" href="tel:07879175585"><span>☎</span>07879 175585</a>
          <a class="contact-link" href="{{ route('home') }}"><span>↗</span>www.thenexteck.com</a>
          <p style="font-size:12px;color:#aeb3cc">Prefer to call? Use the number above. No obligation to proceed with a service.</p>
        </div>
        <div class="formbox">
          <h3>Request a conversation</h3>
          <p>Complete the form and Nexteck can follow up about your enquiry.</p>
          <form id="leadForm">
            <div class="formgrid">
              <div class="field">
                <label for="name">Your name *</label>
                <input id="name" name="name" autocomplete="name" required placeholder="e.g. Alex Morgan">
              </div>
              <div class="field">
                <label for="company">Business name *</label>
                <input id="company" name="company" autocomplete="organization" required placeholder="e.g. Acme Logistics Ltd">
              </div>
              <div class="field">
                <label for="email">Business email *</label>
                <input id="email" name="email" type="email" autocomplete="email" required placeholder="alex@acmelogistics.co.uk">
              </div>
              <div class="field">
                <label for="phone">Phone (optional)</label>
                <input id="phone" name="phone" type="tel" autocomplete="tel" placeholder="+44 7700 900000">
              </div>
              <div class="field full">
                <label for="interest">What would you like help with? *</label>
                <select id="interest" name="interest" required>
                  <option value="">Choose an area</option>
                  <option>Cyber security assessment</option>
                  <option>Vulnerability assessment</option>
                  <option>Cyber Essentials readiness</option>
                  <option>Cloud / Microsoft 365 security</option>
                  <option>Backup and recovery</option>
                  <option>Ongoing security guidance</option>
                  <option>Not sure yet</option>
                </select>
              </div>
              <div class="field full">
                <label for="message">A little about your needs (optional)</label>
                <textarea id="message" name="message" placeholder="What would you like to understand or improve?"></textarea>
              </div>
            </div>
            <label class="consent">
              <input type="checkbox" name="marketing_opt_in" value="yes">
              <span>I'd also like to receive occasional cyber security tips and Nexteck updates by email. I understand I can unsubscribe at any time. (Optional)</span>
            </label>
            <button class="btn btn-purple" type="submit" style="width:100%">Send my enquiry →</button>
            <div class="form-status" id="formStatus" role="status"></div>
            <p class="form-note">By submitting, you ask Nexteck to contact you about this enquiry in accordance with our <a href="{{ route('privacy-policy') }}" style="color:var(--purple);font-weight:700">Privacy Policy</a>.</p>
          </form>
        </div>
      </div>
    </section>
  </main>

  <!-- Global Nexteck Enterprise Footer -->
  @include('partials.footer')

  <a class="btn btn-yellow mobile-cta" href="#challenge">Take the free challenge →</a>

<script>
  const LEAD_ENDPOINT = "{{ route('cybersecurity.submit') }}";
  const QUESTIONS = [
    {c:"People & access",q:"Does each member of staff use their own account?",h:"Shared accounts make it harder to control access and trace activity."},
    {c:"People & access",q:"Is multi-factor authentication enabled for important accounts?",h:"Prioritise email, administrator and remote-access accounts."},
    {c:"People & access",q:"Are staff access rights reviewed when roles change or people leave?",h:"Access should be removed or adjusted promptly when it is no longer needed."},
    {c:"Email & awareness",q:"Do staff know how to report suspicious emails or messages?",h:"A clear reporting route helps people raise concerns quickly."},
    {c:"Email & awareness",q:"Are email accounts protected against common impersonation and phishing risks?",h:"Consider account protection, filtering and appropriate email-domain controls."},
    {c:"Email & awareness",q:"Do staff receive cyber security awareness guidance?",h:"Training should be relevant, repeated and easy to apply."},
    {c:"Devices & software",q:"Are operating systems and business applications updated regularly?",h:"Updates help address known software vulnerabilities."},
    {c:"Devices & software",q:"Are business devices protected with appropriate endpoint security?",h:"Consider device protection, monitoring and configuration."},
    {c:"Devices & software",q:"Are laptops and mobile devices protected if lost or stolen?",h:"Think about encryption, screen locks and the ability to manage devices remotely."},
    {c:"Backups & recovery",q:"Are important business data and systems backed up?",h:"Identify the information and services your business would need to restore."},
    {c:"Backups & recovery",q:"Are backups protected from unauthorised access or ransomware?",h:"Backups should not simply be as exposed as the original data."},
    {c:"Backups & recovery",q:"Have you tested restoring data from a backup?",h:"A backup is only useful if you can restore what you need."},
    {c:"Preparedness",q:"Do you know who to contact and what to do after a cyber incident?",h:"A simple incident plan can reduce confusion during an event."},
    {c:"Preparedness",q:"Do you understand which Cyber Essentials requirements apply to your business?",h:"Cyber Essentials is a UK scheme with defined technical control requirements."},
    {c:"Preparedness",q:"Is someone responsible for keeping your security practices under review?",h:"Clear ownership helps security tasks stay visible and current."}
  ];
  const ANSWERS = [{label:"Yes, consistently",score:2},{label:"Partly / sometimes",score:1},{label:"No",score:0},{label:"Don't know",score:0}];
  let current=0, selected=Array(QUESTIONS.length).fill(null);
  const $=id=>document.getElementById(id);
  function renderQuestion(){
    const q=QUESTIONS[current]; $("qCategory").textContent=q.c; $("qTitle").textContent=q.q; $("qHelp").textContent=q.h;
    $("quizCount").textContent=`Question ${current+1} of ${QUESTIONS.length}`;
    $("progressBar").style.width=`${(current/QUESTIONS.length)*100}%`;
    $("answers").innerHTML="";
    ANSWERS.forEach((a,i)=>{const b=document.createElement("button");b.type="button";b.className="answer"+(selected[current]===i?" selected":"");b.textContent=a.label;b.setAttribute("aria-pressed",selected[current]===i?"true":"false");b.addEventListener("click",()=>{selected[current]=i;renderQuestion()});$("answers").appendChild(b)});
    $("prevBtn").disabled=current===0;$("nextBtn").disabled=selected[current]===null;
    $("nextBtn").textContent=current===QUESTIONS.length-1?"See my snapshot →":"Next question →";
  }
  function calculateResult(){
    const total=selected.reduce((s,v)=>s+(v===null?0:ANSWERS[v].score),0),max=QUESTIONS.length*2,percent=Math.round(total/max*100);
    const areas={};QUESTIONS.forEach((q,i)=>{if(!areas[q.c])areas[q.c]={score:0,max:0,unknown:0};areas[q.c].score+=ANSWERS[selected[i]].score;areas[q.c].max+=2;if(selected[i]===3)areas[q.c].unknown++});
    const sorted=Object.entries(areas).map(([name,v])=>({name,...v,pct:Math.round(v.score/v.max*100)})).sort((a,b)=>a.pct-b.pct);
    let label,summary;if(percent>=80){label="Good foundations indicated";summary="Your answers suggest several useful security practices are in place. Keep reviewing them and validate important controls."}else if(percent>=55){label="Some areas need attention";summary="Your answers suggest a mixture of established practices and areas that may benefit from improvement."}else{label="Prioritise a closer review";summary="Your answers indicate several areas to investigate. Start with the highest-priority gaps and areas you are unsure about."}
    $("resultScore").textContent=`${percent}% indicative score`;$("resultLabel").textContent=label;$("resultSummary").textContent=summary;
    $("resultList").innerHTML="";sorted.slice(0,3).forEach(a=>{const li=document.createElement("li");li.textContent=`${a.name}: ${a.unknown?"Some answers are unknown. ":""}Review the controls and decide whether a closer assessment is needed.`;$("resultList").appendChild(li)});
    $("quizQuestions").style.display="none";$("quizResult").classList.add("show");$("progressBar").style.width="100%";
    window.nexteckAssessment={score:percent,label,answers:QUESTIONS.map((q,i)=>({category:q.c,question:q.q,answer:ANSWERS[selected[i]].label})),priorities:sorted.slice(0,3).map(x=>x.name)};
  }
  $("prevBtn").addEventListener("click",()=>{if(current>0){current--;renderQuestion()}});
  $("nextBtn").addEventListener("click",()=>{if(selected[current]===null)return;if(current<QUESTIONS.length-1){current++;renderQuestion()}else calculateResult()});
  $("restartQuiz").addEventListener("click",()=>{current=0;selected=Array(QUESTIONS.length).fill(null);$("quizResult").classList.remove("show");$("quizQuestions").style.display="block";renderQuestion()});
  $("requestReview").addEventListener("click",()=>{const f=$("interest");f.value="Cyber security assessment";$("message").value="I'd like to discuss my Blind-Spot Challenge results. "+(window.nexteckAssessment?`Indicative score: ${window.nexteckAssessment.score}%. Priority areas: ${window.nexteckAssessment.priorities.join(", ")}.`:"");$("contact").scrollIntoView({behavior:"smooth"})});
  $("leadForm").addEventListener("submit",async e=>{
    e.preventDefault();const status=$("formStatus"),form=e.currentTarget,button=form.querySelector('button[type="submit"]');
    if(!form.reportValidity())return;
    button.disabled=true;button.textContent="Sending…";status.textContent="";
    const data=Object.fromEntries(new FormData(form).entries());
    if(window.nexteckAssessment)data.assessment=JSON.stringify(window.nexteckAssessment);
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    try{
      const res=await fetch(LEAD_ENDPOINT,{
        method:"POST",
        headers:{
          "Content-Type":"application/json",
          "Accept":"application/json",
          "X-CSRF-TOKEN":csrfToken
        },
        body:JSON.stringify(data)
      });
      const json = await res.json();
      if(!res.ok || json.success === false) throw new Error(json.message || "Submission failed");
      status.textContent=json.message || "Thank you. Your enquiry has been submitted.";
      status.style.color="var(--green)";
      form.reset();
    }
    catch(err){
      status.textContent=err.message || "We couldn't submit your enquiry just now. Please call 07879 175585.";
      status.style.color="#b91c1c";
    }
    finally{
      button.disabled=false;
      button.textContent="Send my enquiry →";
    }
  });
  renderQuestion();
</script>
</body>
</html>
