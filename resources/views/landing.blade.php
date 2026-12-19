@extends('site.layout', ['heroHeader' => true])

@push('styles')
  <style>
    .hero-shell {
      position: relative;
      width: 100%;
      min-height: calc(100svh - 44px);
      background: var(--white);
      isolation: isolate;
    }

    .media {
      position: absolute;
      inset: 18px 18px 0;
      overflow: hidden;
      border-radius: 26px;
      background: #173f36 url("assets/nigerian-coastline-poster.jpg") center/cover no-repeat;
    }
    .media video {
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center 45%;
      filter: saturate(.82) contrast(1.04);
    }
    .media::after {
      content: "";
      position: absolute;
      inset: 0;
      background:
        linear-gradient(180deg, rgba(4,18,15,.42) 0%, rgba(4,18,15,.12) 34%, rgba(4,18,15,.6) 100%),
        linear-gradient(90deg, rgba(5,31,25,.32), transparent 48%, rgba(5,24,20,.18));
      pointer-events: none;
    }

    .topbar {
      position: absolute;
      z-index: 3;
      top: clamp(38px, 4vw, 54px);
      left: 50%;
      width: min(1120px, calc(100% - clamp(64px, 10vw, 140px)));
      min-height: 62px;
      transform: translateX(-50%);
      display: grid;
      grid-template-columns: auto 1fr;
      align-items: center;
      gap: 24px;
      padding: 8px 28px;
      border: 1px solid rgba(255,255,255,.78);
      border-radius: 999px;
      background: rgba(255,255,255,.94);
      box-shadow: 0 14px 36px rgba(5,22,18,.18);
      backdrop-filter: blur(16px);
    }
    .brand {
      grid-column: 1;
      grid-row: 1;
      justify-self: start;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      justify-content: center;
      text-decoration: none;
      font-size: .72rem;
      line-height: 1.06;
      font-weight: 800;
      letter-spacing: -.02em;
    }
    .brand img { display: block; width: auto; height: 58px; }
    .brand small {
      display: block;
      margin-top: 3px;
      color: var(--green);
      font-size: .6rem;
      letter-spacing: .13em;
    }
    .nav {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: clamp(18px, 2.4vw, 34px);
    }
    .nav a {
      text-decoration: none;
      font-size: .79rem;
      font-weight: 700;
      white-space: nowrap;
    }
    .nav-menu { grid-column: 2; grid-row: 1; justify-self: end; }
    .nav a:hover, .nav a:focus-visible { color: var(--green); }
    .content {
      position: absolute;
      z-index: 2;
      /* Centred, then nudged down so the text clears the floating nav. */
      inset: calc(50% + clamp(20px, 5vh, 52px)) auto auto 50%;
      width: min(880px, calc(100% - 44px));
      transform: translate(-50%, -50%);
      color: var(--white);
      text-align: center;
      text-shadow: 0 2px 18px rgba(0,0,0,.24);
    }
    .eyebrow {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 13px;
      min-height: auto;
      padding: 0;
      color: rgba(255,255,255,.92);
      font-size: .74rem;
      font-weight: 800;
      letter-spacing: .16em;
      text-transform: uppercase;
    }
    .eyebrow::before, .eyebrow::after {
      content: "";
      width: 34px;
      height: 2px;
      border-radius: 999px;
      background: var(--gold);
    }
    /* Display headings use Fraunces; body text stays Plus Jakarta Sans. */
    h1, h2, .image-copy h3, .agenda-theme, .tracks-intro h3 {
      font-family: "Fraunces", Georgia, serif;
      font-optical-sizing: auto;
      font-weight: 600;
    }
    h1 {
      max-width: 860px;
      margin: 16px auto 26px;
      font-size: clamp(4.8rem, 10vw, 10rem);
      line-height: .9;
      letter-spacing: -.035em;
    }
    .headline-line { display: block; }
    /* Scale contrast: a small lead-in line over one oversized gold word. */
    .headline-light { margin-bottom: .08em; font-size: .4em; font-weight: 500; line-height: 1.1; letter-spacing: -.01em; }
    .headline-gold { color: var(--gold); }
    .intro {
      max-width: 650px;
      margin: 0 auto;
      font-size: clamp(.96rem, 1.15vw, 1.1rem);
      line-height: 1.55;
      font-weight: 500;
    }
    .hero-meta {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      margin: 16px auto 0;
      color: rgba(255,255,255,.86);
      font-size: .86rem;
      font-weight: 700;
    }
    .hero-meta-icon { width: 22px; height: 22px; flex: none; display: grid; place-items: center; color: var(--gold); }
    .hero-meta-icon svg { width: 20px; height: 20px; }
    .hero-meta strong { color: var(--white); font-weight: 800; }
    .hero-meta-separator { margin: 0 7px; color: var(--gold); }
    .actions {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 12px;
      margin-top: 21px;
    }
    .button {
      min-height: 50px;
      padding: 0 22px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border: 1px solid rgba(255,255,255,.62);
      border-radius: 999px;
      background: rgba(6,25,21,.28);
      color: var(--white);
      text-decoration: none;
      font-size: .84rem;
      font-weight: 800;
      backdrop-filter: blur(8px);
      transition: transform .2s ease, background .2s ease;
    }
    .button.primary { background: var(--white); color: var(--ink); border-color: var(--white); }
    .button:hover, .button:focus-visible { transform: translateY(-2px); }

    .event-bar {
      position: absolute;
      z-index: 4;
      left: 50%;
      bottom: 0;
      width: min(1040px, calc(100% - clamp(32px, 7vw, 100px)));
      min-height: 78px;
      transform: translate(-50%, 50%);
      display: grid;
      grid-template-columns: 1fr 1.15fr .95fr;
      align-items: center;
      gap: 0;
      padding: 10px 24px;
      border-radius: 24px;
      background: rgba(255,255,255,.96);
      box-shadow: 0 10px 24px rgba(5,22,18,.11);
      backdrop-filter: blur(14px);
    }
    .fact {
      min-width: 0;
      padding: 2px 20px;
      display: flex;
      align-items: center;
      gap: 12px;
      border-right: 1px solid rgba(7,19,15,.14);
    }
    .fact:first-child { padding-left: 0; }
    .fact-copy { min-width: 0; }
    .fact-icon {
      width: 26px;
      height: 26px;
      flex: none;
      display: grid;
      place-items: center;
      color: var(--green);
    }
    .fact-icon svg { width: 20px; height: 20px; }
    .fact-label {
      display: block;
      margin-bottom: 5px;
      color: #6a746f;
      font-size: .66rem;
      font-weight: 800;
      letter-spacing: .11em;
      text-transform: uppercase;
    }
    .fact-value {
      display: block;
      overflow: hidden;
      text-overflow: ellipsis;
      font-size: .84rem;
      font-weight: 800;
      white-space: nowrap;
    }
    .play-toggle {
      position: absolute;
      z-index: 5;
      right: clamp(38px, 4vw, 58px);
      bottom: 58px;
      width: 44px;
      height: 44px;
      display: grid;
      place-items: center;
      border: 1px solid rgba(255,255,255,.5);
      border-radius: 50%;
      background: rgba(5,28,23,.38);
      color: var(--white);
      cursor: pointer;
      backdrop-filter: blur(9px);
    }
    .play-toggle svg { width: 18px; }

    .conference-story {
      padding: clamp(118px, 11vw, 164px) 24px clamp(76px, 8vw, 118px);
      background: #f3f5f1;
    }
    .story-wrap { width: min(var(--content-width), 100%); margin: 0 auto; }
    .section-label {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 14px;
      color: var(--green);
      font-size: .7rem;
      font-weight: 800;
      letter-spacing: .15em;
      text-transform: uppercase;
    }
    .section-label::before {
      content: "";
      width: 26px;
      height: 2px;
      border-radius: 999px;
      background: var(--gold);
    }
    .story-grid {
      display: grid;
      grid-template-columns: 1.05fr .88fr 1.05fr;
      gap: 18px;
      align-items: stretch;
    }
    .story-intro {
      padding: 26px 22px 6px 0;
      border-top: 1px solid rgba(7,19,15,.18);
    }
    .story-intro .section-label { margin-bottom: 18px; }
    .story-intro h2 {
      margin: 0 0 18px;
      max-width: 380px;
      font-size: clamp(2.25rem, 3.55vw, 3.75rem);
      line-height: 1.04;
      letter-spacing: -.02em;
    }
    .story-intro p {
      max-width: 430px;
      margin: 0;
      color: #56605b;
      font-size: .95rem;
      line-height: 1.7;
    }
    .story-points {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
      margin-top: 26px;
    }
    .story-point {
      display: flex;
      align-items: center;
      gap: 8px;
      color: #34423b;
      font-size: .74rem;
      font-weight: 800;
    }
    .story-point::before {
      content: "";
      width: 7px;
      height: 7px;
      flex: none;
      border-radius: 50%;
      background: var(--gold);
    }
    .story-link {
      display: inline-flex;
      margin-top: 38px;
      color: var(--ink);
      font-size: .8rem;
      font-weight: 800;
      text-decoration-thickness: 1px;
      text-underline-offset: 5px;
    }
    .story-image-card {
      position: relative;
      min-height: 470px;
      overflow: hidden;
      border-radius: 24px;
      background: var(--green);
    }
    .story-image-card img { width: 100%; height: 100%; object-fit: cover; object-position: center center; transform: scale(1.03); transform-origin: center; display: block; }
    .story-image-card::after {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(180deg, rgba(5,27,22,.05), rgba(5,27,22,.7));
    }
    .image-copy {
      position: absolute;
      z-index: 1;
      left: 24px;
      right: 24px;
      bottom: 24px;
      color: var(--white);
    }
    .image-copy span {
      display: inline-block;
      margin-bottom: 10px;
      font-size: .67rem;
      font-weight: 800;
      letter-spacing: .13em;
      text-transform: uppercase;
    }
    .image-copy h3 { margin: 0; font-size: clamp(1.8rem, 2.5vw, 2.7rem); line-height: 1.03; letter-spacing: -.02em; }
    .story-side { display: grid; grid-template-rows: auto 1fr; gap: 16px; }
    .quick-facts, .purpose-card {
      border-radius: 22px;
      background: var(--white);
      box-shadow: 0 14px 40px rgba(12,43,35,.06);
    }
    .quick-facts { padding: 8px 22px; }
    .quick-row {
      display: grid;
      grid-template-columns: 92px 1fr;
      gap: 16px;
      padding: 15px 0;
      border-bottom: 1px solid rgba(7,19,15,.1);
    }
    .quick-row:last-child { border-bottom: 0; }
    .quick-row span { color: #7a827e; font-size: .7rem; font-weight: 700; }
    .quick-row strong { font-size: .78rem; line-height: 1.4; text-align: right; }
    .purpose-card {
      position: relative;
      overflow: hidden;
      isolation: isolate;
      min-height: 215px;
      padding: 25px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    /* Ghost of the HCDC logo mark, bleeding off the top-right corner. */
    .purpose-card::after {
      content: "";
      position: absolute;
      z-index: -1;
      top: -58px;
      right: -58px;
      width: 270px;
      height: 270px;
      background: url("assets/favicon.svg?v=hcdc") center / contain no-repeat;
      opacity: .08;
      pointer-events: none;
    }
    .purpose-card small { color: var(--green); font-size: .68rem; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; }
    .purpose-card p { margin: 20px 0; font-size: 1rem; line-height: 1.58; }
    .purpose-card a { align-self: flex-start; color: var(--ink); font-size: .76rem; font-weight: 800; text-underline-offset: 5px; }

    .why-section {
      padding: clamp(118px, 10vw, 154px) 24px clamp(86px, 8vw, 124px);
      background: #f3f5f1;
    }
    .why-wrap { width: min(var(--content-width), 100%); margin: 0 auto; }
    .why-grid {
      display: grid;
      grid-template-columns: minmax(0, .96fr) minmax(0, 1.04fr);
      gap: clamp(48px, 7vw, 104px);
      align-items: start;
    }
    .why-copy { position: relative; z-index: 2; min-width: 0; padding-top: 8px; }
    .why-copy h2 {
      width: max-content;
      max-width: none;
      margin: 18px 0 24px;
      font-size: clamp(4.1rem, 6.8vw, 7rem);
      line-height: .98;
      letter-spacing: -.065em;
    }
    .why-line { display: block; white-space: nowrap; }
    @media (min-width: 981px) {
      .why-copy h2 {
        --why-colour-split: calc(48% + clamp(25px, 3.64vw, 54px));
        width: min(var(--content-width), calc(100vw - 48px));
      }
      .why-line {
        color: transparent;
        background: linear-gradient(90deg,
          var(--ink) 0,
          var(--ink) var(--why-colour-split),
          #fff var(--why-colour-split),
          #fff 100%);
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
      }
    }
    .why-copy > p {
      max-width: 660px;
      margin: 0 0 20px;
      color: #5f6964;
      font-size: 1rem;
      line-height: 1.72;
    }
    .why-highlights {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
      margin-top: 30px;
    }
    .why-highlight {
      min-height: 116px;
      padding: 22px 22px 20px;
      border: 1px solid rgba(7,19,15,.13);
      border-radius: 17px;
      background: rgba(255,255,255,.72);
    }
    .why-highlight strong { display: block; margin-bottom: 9px; font-size: .9rem; }
    .why-highlight span { display: block; color: #68716d; font-size: .82rem; line-height: 1.55; }
    .why-visual {
      position: relative;
      z-index: 1;
      width: 100%;
      min-height: 640px;
      margin: 72px 0 0;
      overflow: hidden;
      border-radius: 28px;
      background: #dfe5df;
    }
    .why-visual img { width: 100%; height: 100%; position: absolute; inset: 0; display: block; object-fit: cover; object-position: center; transition: transform .8s ease; }
    .why-visual:hover img { transform: scale(1.025); }
    .why-visual::after {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(180deg, transparent 64%, rgba(5,24,20,.14));
      pointer-events: none;
    }
    .why-caption {
      position: absolute;
      z-index: 1;
      left: 24px;
      right: 24px;
      bottom: 24px;
      min-height: 72px;
      display: grid;
      align-content: center;
      gap: 6px;
      padding: 18px 22px;
      border: 1px solid rgba(255,255,255,.72);
      border-radius: 18px;
      background: rgba(255,255,255,.94);
      box-shadow: 0 10px 24px rgba(5,22,18,.08);
      backdrop-filter: blur(12px);
    }
    .why-caption strong { font-size: .88rem; line-height: 1.4; }
    .why-caption span { flex: none; color: var(--green); font-size: .75rem; font-weight: 800; }

    .programme-section {
      position: relative;
      overflow: hidden;
      padding: clamp(88px, 9vw, 132px) 24px;
      background: #082a21;
      color: var(--white);
    }
    .programme-section::before {
      content: "PROGRAMME";
      position: absolute;
      top: -2.5vw;
      right: -1vw;
      color: rgba(255,255,255,.025);
      font-size: clamp(7rem, 18vw, 17rem);
      line-height: .8;
      font-weight: 800;
      letter-spacing: -.08em;
      pointer-events: none;
    }
    .programme-wrap, .speakers-wrap, .awards-wrap, .registration-wrap, .overview-wrap {
      position: relative;
      width: min(var(--content-width), 100%);
      margin: 0 auto;
    }
    .programme-heading {
      display: grid;
      grid-template-columns: .9fr 1.1fr;
      gap: clamp(34px, 6vw, 88px);
      align-items: end;
      margin-bottom: clamp(32px, 4vw, 48px);
    }
    .programme-section .section-kicker { color: #dce9e3; }
    .programme-heading h2, .speakers-heading h2, .awards-copy h2, .registration-copy h2 {
      margin: 0;
      font-size: clamp(2.8rem, 5.2vw, 5.4rem);
      line-height: .98;
      letter-spacing: -.02em;
    }
    .programme-lede {
      max-width: 560px;
      margin: 0 0 4px;
      color: rgba(255,255,255,.67);
      font-size: 1rem;
      line-height: 1.75;
    }
    .programme-cta {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      margin-top: 22px;
      padding: 13px 22px;
      border: 1px solid rgba(255,255,255,.28);
      border-radius: 999px;
      color: var(--white);
      font-size: .82rem;
      font-weight: 800;
      text-decoration: none;
      transition: background .2s ease, border-color .2s ease, color .2s ease;
    }
    .programme-cta:hover, .programme-cta:focus-visible { background: var(--gold); border-color: var(--gold); color: var(--ink); }
    .programme-layout {
      display: grid;
      grid-template-columns: .84fr 1.16fr;
      gap: clamp(28px, 4vw, 56px);
      align-items: start;
    }
    .flipbook-column,
    .agenda-column { min-width: 0; }
    .flipbook-card {
      position: relative;
      border: 1px solid rgba(255,255,255,.16);
      border-radius: 22px;
      background: rgba(255,255,255,.05);
      box-shadow: 0 30px 70px rgba(0,0,0,.45);
      overflow: hidden;
    }
    .flipbook-card::before {
      content: "";
      position: absolute;
      top: 0;
      left: 22px;
      right: 22px;
      height: 2px;
      z-index: 1;
      border-radius: 99px;
      background: linear-gradient(90deg, var(--gold), rgba(229,189,85,.12));
    }
    /* Portrait, like the programme pages, so a page fills the frame and the viewer's toolbar shows. */
    .flipbook-frame {
      position: relative;
      aspect-ratio: 3 / 4;
      background: #061b16;
      overflow: hidden;
    }
    .flipbook-frame iframe {
      position: absolute;
      inset: 0;
      width: 100% !important;
      height: 100% !important;
      border: 0;
    }

    .agenda-list {
      display: grid;
      border-top: 1px solid rgba(255,255,255,.16);
    }
    .agenda-day {
      display: grid;
      grid-template-columns: 1fr 1.45fr;
      gap: clamp(20px, 3vw, 40px);
      padding: 24px 0;
      border-bottom: 1px solid rgba(255,255,255,.12);
    }
    .agenda-date {
      display: block;
      color: var(--gold);
      font-size: .64rem;
      font-weight: 800;
      letter-spacing: .12em;
      text-transform: uppercase;
    }
    .agenda-head h3 {
      margin: 8px 0 0;
      font-size: 1.32rem;
      line-height: 1.08;
      letter-spacing: -.02em;
      font-weight: 800;
    }
    .agenda-theme {
      display: block;
      margin-top: 9px;
      color: var(--white);
      font-size: 1.02rem;
      line-height: 1.22;
    }
    .agenda-sessions {
      list-style: none;
      margin: 0;
      padding: 0;
      align-self: center;
    }
    .agenda-sessions li {
      display: grid;
      grid-template-columns: 88px 1fr;
      gap: 14px;
      padding: 7px 0;
    }
    .agenda-sessions time { color: var(--gold); font-size: .72rem; font-weight: 800; line-height: 1.5; }
    .agenda-sessions span { color: rgba(255,255,255,.82); font-size: .88rem; line-height: 1.5; }
    .tracks-band {
      display: grid;
      grid-template-columns: .75fr 1.25fr;
      gap: 46px;
      margin-top: 78px;
      padding: clamp(26px, 4vw, 46px);
      border: 1px solid rgba(255,255,255,.15);
      border-radius: 26px;
      background: rgba(255,255,255,.055);
    }
    .tracks-intro h3 { max-width: 340px; margin: 10px 0 14px; font-size: clamp(2rem, 3.2vw, 3.2rem); line-height: 1; letter-spacing: -.02em; }
    .tracks-intro p { margin: 0; color: rgba(255,255,255,.58); font-size: .86rem; line-height: 1.65; }
    .track-rows { border-top: 1px solid rgba(255,255,255,.2); }
    .track-row {
      display: grid;
      grid-template-columns: 82px 1fr 1fr;
      gap: 20px;
      padding: 19px 0;
      border-bottom: 1px solid rgba(255,255,255,.14);
    }
    .track-row > span { color: var(--gold); font-size: .7rem; font-weight: 800; text-transform: uppercase; }
    .track-row strong { display: block; margin-bottom: 5px; font-size: .84rem; line-height: 1.35; }
    .track-row small { color: rgba(255,255,255,.48); font-size: .7rem; }

    .speakers-section { padding: clamp(56px, 6vw, 92px) 24px; background: var(--white); }
    .speakers-heading {
      display: grid;
      grid-template-columns: 1fr .8fr;
      gap: 60px;
      align-items: end;
    }
    .speakers-heading p { max-width: 470px; margin: 0 0 5px; color: #5f6a65; font-size: .96rem; line-height: 1.7; }
    .speakers-heading p a, .partners-section .speakers-heading p a { color: var(--green); font-weight: 700; }

    /* Sliding row (speakers): items drift right to left and pause on hover or focus.
       Without JS or with reduced motion they are swipeable rows. --per-view sets how many fit across. */
    .marquee { --gap: 16px; --per-view: 5; --wrap: min(var(--content-width), calc(100vw - 48px)); margin-top: 52px; overflow-x: auto; scroll-snap-type: x mandatory; scrollbar-width: thin; }
    .marquee.is-running { overflow: hidden; -webkit-mask-image: linear-gradient(90deg, transparent, #000 4%, #000 96%, transparent); mask-image: linear-gradient(90deg, transparent, #000 4%, #000 96%, transparent); }
    .marquee-track { display: flex; gap: var(--gap); width: max-content; }
    .marquee.is-running .marquee-track { animation: marquee-scroll var(--marquee-duration, 36s) linear infinite; }
    .marquee.is-running:hover .marquee-track,
    .marquee.is-running:focus-within .marquee-track { animation-play-state: paused; }
    /* --marquee-distance is one full set of items in pixels, measured by the script. */
    @keyframes marquee-scroll { to { transform: translateX(var(--marquee-distance, calc(-50% - var(--gap) / 2))); } }
    .marquee-track > * { flex: 0 0 calc((var(--wrap) - (var(--per-view) - 1) * var(--gap)) / var(--per-view)); scroll-snap-align: start; }
    .speaker-card { margin: 0; overflow: hidden; border-radius: 20px; background: #f7f8f5; }
    .speaker-photo { aspect-ratio: 1; overflow: hidden; background: #edf1ec; }
    .speaker-photo img { display: block; width: 100%; height: 100%; object-fit: cover; object-position: center 18%; }
    .speaker-card figcaption { padding: 14px 16px 16px; }
    .speaker-card h3 { margin: 0 0 4px; font-size: 1rem; line-height: 1.3; letter-spacing: -.02em; }
    .speaker-card p { margin: 0; color: #66716c; font-size: .76rem; line-height: 1.45; }

    .overview-section { padding: clamp(56px, 6vw, 92px) 24px; background: #faf9f5; }
    .overview-layout { display: grid; grid-template-columns: 45% 1fr; gap: 6%; align-items: center; }
    .overview-photo { position: relative; align-self: stretch; min-height: 400px; }
    .overview-photo img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: 59% center; border-radius: 22px; }
    .overview-section .section-kicker { color: #756039; margin-bottom: 12px; }
    .overview-section h2 { margin: 0 0 28px; color: #242c2a; font-size: clamp(2.1rem, 3.6vw, 3.5rem); line-height: 1.05; letter-spacing: -.02em; }
    .overview-day { display: grid; grid-template-columns: 44px 1fr 32px; gap: clamp(12px, 1.6vw, 24px); align-items: center; padding-block: 20px; border-top: 1px solid #dfe3dd; color: inherit; text-decoration: none; }
    .overview-day:last-child { border-bottom: 1px solid #dfe3dd; }
    .overview-day time { text-align: center; font-size: 1.95rem; font-weight: 800; line-height: 1; color: #99681e; letter-spacing: -.05em; }
    .overview-day time span { display: block; margin-top: 5px; text-transform: uppercase; font-size: .67rem; letter-spacing: .14em; }
    .overview-day strong { display: block; font-size: clamp(1rem, 1.35vw, 1.2rem); letter-spacing: -.025em; color: #242c2a; }
    .overview-day small { display: block; color: #59605d; font-size: .89rem; margin-top: 3px; }
    .overview-day svg { width: 32px; height: 32px; padding: 6px; border: 1px solid #dfe3dd; border-radius: 50%; fill: none; stroke: currentColor; stroke-width: 1.6; stroke-linecap: round; stroke-linejoin: round; }
    .overview-day:is(:hover, :focus-visible) svg { background: #f2cc78; border-color: #f2cc78; }
    .overview-day:is(:hover, :focus-visible) strong { text-decoration: underline; text-underline-offset: 4px; }

    .exhibition-section { padding: clamp(86px, 9vw, 132px) 24px; background: #f2f4ef; }
    .exhibition-card { position: relative; overflow: hidden; isolation: isolate; display: flex; align-items: center; min-height: clamp(520px, 46vw, 640px); border-radius: 28px; background: #061b16; color: var(--white); }
    .exhibition-bg { position: absolute; inset: 0; z-index: -2; width: 100%; height: 100%; object-fit: cover; object-position: 62% center; }
    /* Dark green wash on the left keeps the copy legible; the booth stays visible on the right. */
    .exhibition-card::before { content: ""; position: absolute; inset: 0; z-index: -1; background: linear-gradient(90deg, rgba(6,27,22,.96) 0%, rgba(6,27,22,.88) 34%, rgba(6,27,22,.35) 62%, rgba(6,27,22,0) 82%); }
    .exhibition-copy { max-width: 520px; padding: clamp(32px, 5vw, 64px); }
    .exhibition-copy .section-kicker { color: var(--gold); }
    .exhibition-copy h2 { margin: 0 0 18px; color: var(--white); font-size: clamp(2.6rem, 4.6vw, 4.4rem); line-height: 1; letter-spacing: -.02em; }
    .exhibition-copy p { margin: 0 0 30px; color: rgba(255,255,255,.74); font-size: .96rem; line-height: 1.7; }
    .exhibition-contact { display: inline-flex; align-items: center; gap: 10px; min-height: 52px; padding: 0 24px; border-radius: 999px; background: var(--gold); color: var(--ink); text-decoration: none; font-size: .84rem; font-weight: 800; transition: transform .2s ease, background .2s ease; }
    .exhibition-contact svg { width: 17px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .exhibition-contact:hover, .exhibition-contact:focus-visible { background: #ffda8e; transform: translateY(-2px); }
    .exhibition-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 12px 22px; }
    .exhibition-more { display: inline-flex; align-items: center; min-height: 44px; color: var(--white); font-size: .84rem; font-weight: 800; text-decoration: underline; text-decoration-color: var(--gold); text-decoration-thickness: 2px; text-underline-offset: 6px; }
    .exhibition-more:hover, .exhibition-more:focus-visible { color: var(--gold); }

    .partners-section { padding: clamp(86px, 9vw, 132px) 24px 0; background: var(--white); }
    .partners-grid { display: grid; grid-template-columns: repeat(6, 1fr); gap: 1px; margin-top: 52px; overflow: hidden; border: 1px solid #dfe3dd; border-radius: 18px; background: #dfe3dd; }
    .partners-grid div { display: grid; place-items: center; height: 140px; overflow: hidden; background: white; }
    .partners-grid img { width: 77%; height: 84px; object-fit: contain; }
    /* The source artwork includes a summit-specific host caption above the logo. */
    .partners-grid img[alt="NNPC"] { width: auto; max-width: 92%; clip-path: inset(21% 0 0); transform: translateY(-10%); }
    .partners-grid img[alt="NLNG"] { transform: scale(1.35); width: 60%; }

    .awards-section {
      position: relative;
      overflow: hidden;
      min-height: 660px;
      display: flex;
      align-items: center;
      padding: clamp(88px, 9vw, 132px) 24px;
      background: #0a251e;
      color: var(--white);
    }
    .awards-section::before {
      content: "EXCELLENCE";
      position: absolute;
      left: -1vw;
      bottom: -2vw;
      color: rgba(255,255,255,.035);
      font-size: clamp(6rem, 16vw, 15rem);
      line-height: .75;
      font-weight: 800;
      letter-spacing: -.08em;
      pointer-events: none;
    }
    .award-ghost {
      position: absolute;
      right: clamp(-100px, -4vw, -24px);
      top: 50%;
      height: 120%;
      max-width: 54vw;
      transform: translateY(-48%) rotate(4deg);
      object-fit: contain;
      opacity: .24;
      filter: saturate(.78) contrast(.9);
      pointer-events: none;
    }
    .awards-copy { position: relative; z-index: 1; width: min(660px, 64%); }
    .awards-copy .section-kicker { color: #e9d9a9; }
    .awards-copy h2 { max-width: 620px; }
    .awards-copy > p { max-width: 570px; margin: 24px 0 34px; color: rgba(255,255,255,.66); font-size: 1rem; line-height: 1.75; }
    .award-meta { display: flex; flex-wrap: wrap; gap: 0; border-top: 1px solid rgba(255,255,255,.2); border-bottom: 1px solid rgba(255,255,255,.2); }
    .award-detail { min-width: 190px; padding: 20px 30px 20px 0; margin-right: 30px; }
    .award-detail + .award-detail { border-left: 1px solid rgba(255,255,255,.18); padding-left: 30px; }
    .award-detail span { display: block; margin-bottom: 7px; color: var(--gold); font-size: .66rem; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; }
    .award-detail strong { font-size: .84rem; }
    .award-link { display: inline-flex; margin-top: 32px; color: var(--white); font-size: .8rem; font-weight: 800; text-underline-offset: 5px; }

    .registration-section { padding: clamp(40px, 5vw, 72px) 24px clamp(84px, 9vw, 126px); background: var(--white); }
    .register-band { display: grid; grid-template-columns: minmax(0, 1fr) minmax(368px, 420px); gap: clamp(32px, 5vw, 72px); align-items: center; padding: clamp(36px, 6vw, 72px); border-radius: 28px; background: #0b0d0c; color: var(--white); }
    .register-band .section-kicker { color: var(--gold); }
    .register-band h2 { max-width: 720px; margin: 0 0 14px; color: var(--white); font-size: clamp(2.6rem, 4.8vw, 4.9rem); line-height: .98; letter-spacing: -.02em; }
    .register-band p { max-width: 650px; margin: 0; color: rgba(255,255,255,.62); font-size: .98rem; line-height: 1.7; }
    .register-steps { display: grid; gap: 0; max-width: 460px; margin: 30px 0 0; padding: 0; list-style: none; counter-reset: reg; border-top: 1px solid rgba(255,255,255,.14); }
    .register-steps li { display: flex; align-items: center; gap: 14px; padding: 13px 0; border-bottom: 1px solid rgba(255,255,255,.14); color: rgba(255,255,255,.82); font-size: .9rem; font-weight: 600; counter-increment: reg; }
    .register-steps li::before { content: counter(reg); flex: none; display: grid; place-items: center; width: 28px; height: 28px; border: 1px solid rgba(229,189,85,.55); border-radius: 50%; color: var(--gold); font-size: .76rem; font-weight: 800; }

    /* The code card: code, then the reCAPTCHA, then Continue. 368px minimum keeps the 304px widget inside 32px padding. */
    .register-card { padding: 32px; border-radius: 20px; background: var(--white); color: var(--ink); }
    .register-card small { display: block; color: #124a3b; font-size: .7rem; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; }
    .register-card strong { display: block; margin: 8px 0 22px; font-size: 1.45rem; line-height: 1.15; letter-spacing: -.04em; }
    .code-label { display: block; margin-bottom: 8px; color: var(--ink); font-size: .78rem; font-weight: 700; }
    .code-input { display: block; width: 100%; min-height: 54px; padding: 0 18px; border: 1px solid #d3d9d2; border-radius: 14px; background: #fbfcfa; color: var(--ink); font: 800 1rem var(--sans); letter-spacing: .14em; text-transform: uppercase; transition: border-color .2s ease, box-shadow .2s ease, background .2s ease; }
    .code-input::placeholder { color: #9aa39e; font-weight: 600; letter-spacing: .06em; text-transform: none; }
    .code-input:focus { outline: none; border-color: var(--green); background: var(--white); box-shadow: 0 0 0 4px rgba(229,189,85,.32); }
    .code-input[aria-invalid="true"] { border-color: #c4572f; }
    .register-card .code-error { margin: 8px 0 0; color: #a2401b; font-size: .8rem; font-weight: 600; line-height: 1.45; }
    .register-card .captcha-field { display: flex; flex-direction: column; align-items: center; margin: 20px 0 0; padding-top: 20px; border-top: 1px solid #e7ebe5; }
    .register-card .captcha-field .field-error { align-self: stretch; margin-top: 8px; text-align: center; }
    .register-pill { display: flex; gap: 10px; width: 100%; min-height: 52px; margin-top: 20px; align-items: center; justify-content: center; border-radius: 999px; background: var(--gold); color: var(--ink); text-decoration: none; font-size: .86rem; font-weight: 800; transition: transform .2s ease, background .2s ease; }
    .register-pill svg { width: 18px; height: 18px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; transition: transform .2s ease; }
    .register-pill:hover, .register-pill:focus-visible { background: #ffda8e; transform: translateY(-2px); }
    .register-pill:hover svg { transform: translateX(3px); }
    button.register-pill { border: 0; font-family: var(--sans); cursor: pointer; }
    .register-band .code-help { max-width: none; margin: 16px 0 0; color: #66716c; font-size: .76rem; line-height: 1.55; text-align: center; }

    @keyframes nav-drop {
      from { opacity: 0; transform: translate(-50%, -24px); }
      to { opacity: 1; transform: translate(-50%, 0); }
    }
    @keyframes media-settle {
      from { opacity: .5; transform: scale(1.12); filter: saturate(.55) contrast(1.08); }
      to { opacity: 1; transform: scale(1); filter: saturate(.82) contrast(1.04); }
    }
    @keyframes story-settle {
      from { opacity: .5; transform: scale(1.1); filter: saturate(.55) contrast(1.08); }
      to { opacity: 1; transform: scale(1.03); filter: saturate(.9) contrast(1.03); }
    }
    @keyframes hero-up {
      from { opacity: 0; transform: translateY(28px); filter: blur(5px); }
      to { opacity: 1; transform: translateY(0); filter: blur(0); }
    }
    @keyframes headline-reveal {
      from { opacity: 0; transform: translateY(42px); clip-path: inset(0 0 100% 0); }
      /* Negative inset so italic overhang and descenders (the "y") are not cut off. */
      to { opacity: 1; transform: translateY(0); clip-path: inset(-.2em -.3em -.3em -.3em); }
    }
    @keyframes bar-rise {
      from { opacity: 0; transform: translate(-50%, calc(50% + 42px)); }
      to { opacity: 1; transform: translate(-50%, 50%); }
    }
    @keyframes control-pop {
      from { opacity: 0; transform: scale(.6) rotate(-20deg); }
      to { opacity: 1; transform: scale(1) rotate(0); }
    }

    .motion-ready .topbar { animation: nav-drop .8s cubic-bezier(.22,.8,.25,1) .08s both; }
    .motion-ready .media video { animation: media-settle 1.8s cubic-bezier(.2,.75,.2,1) both; }
    .motion-ready .eyebrow { animation: hero-up .7s ease .26s both; }
    .motion-ready .headline-line { animation: headline-reveal .92s cubic-bezier(.18,.78,.22,1) both; }
    .motion-ready .headline-light { animation-delay: .34s; }
    .motion-ready .headline-gold { animation-delay: .46s; }
    .motion-ready .intro { animation: hero-up .75s ease .58s both; }
    .motion-ready .hero-meta { animation: hero-up .75s ease .64s both; }
    .motion-ready .actions { animation: hero-up .75s ease .72s both; }
    .motion-ready .event-bar { animation: bar-rise .85s cubic-bezier(.18,.8,.22,1) .8s both; }
    .motion-ready .play-toggle { animation: control-pop .62s cubic-bezier(.2,.85,.3,1.2) .88s both; }

    .motion-ready .story-image-card.is-visible img { animation: story-settle 1.25s ease .16s both; }
    .story-image-card:hover img { animation: none; transform: scale(1.07); transition: transform .7s ease; }

    @media (max-width: 980px) {
      .topbar { grid-template-columns: auto 1fr auto; }
      .nav { display: none; }
      .topbar::before { display: none; }
      .topbar::after {
        grid-column: 3;
        content: "6–8 APRIL 2027 · ABUJA";
        justify-self: end;
        color: #5e6964;
        font-size: .66rem;
        font-weight: 800;
        letter-spacing: .08em;
      }
      .event-bar { grid-template-columns: 1fr 1.2fr; }
      .event-bar .fact:nth-child(3) { display: none; }
      h1 { font-size: clamp(5rem, 13vw, 8rem); }
      .story-grid { grid-template-columns: 1fr 1fr; }
      .story-intro { grid-column: 1 / -1; padding-right: 0; }
      .why-grid { grid-template-columns: 1fr; gap: 38px; }
      .why-copy h2 { max-width: none; }
      .why-visual { width: auto; min-height: 560px; margin: 0; }
      .programme-heading, .speakers-heading { grid-template-columns: 1fr; gap: 24px; }
      .programme-layout { grid-template-columns: 1fr; }
      .flipbook-column { width: 100%; max-width: 460px; margin: 0 auto; }
      .tracks-band { grid-template-columns: 1fr; gap: 32px; }
      .speaker-carousel { --per-view: 3; }
      .partners-grid { grid-template-columns: repeat(3, 1fr); }
      .exhibition-card::before { background: linear-gradient(90deg, rgba(6,27,22,.95) 0%, rgba(6,27,22,.82) 52%, rgba(6,27,22,.3) 100%); }
      .overview-layout { grid-template-columns: 39% 1fr; gap: 4%; }
      .awards-copy { width: 68%; }
      .award-ghost { right: -120px; max-width: 62vw; opacity: .2; }
      .register-band { grid-template-columns: 1fr; }
      .register-card { width: 100%; max-width: 460px; }
    }

    @media (max-width: 620px) {
      .hero-shell {
        min-height: calc(100svh - 44px);
      }
      .media { inset: 10px 10px 0; border-radius: 20px; }
      .topbar {
        top: 26px;
        width: calc(100% - 28px);
        min-height: 58px;
        padding: 7px 17px;
        gap: 8px;
      }
      .brand img { height: 46px; }
      .brand { font-size: .66rem; }
      .brand small { font-size: .55rem; }
      .content {
        top: 45%;
        width: calc(100% - 36px);
        transform: translate(-50%, -50%);
      }
      .eyebrow { gap: 8px; font-size: .63rem; letter-spacing: .08em; }
      .eyebrow::before, .eyebrow::after { width: 18px; height: 1px; }
      h1 {
        margin-top: 15px;
        font-size: clamp(3.2rem, 17.5vw, 5.4rem);
        line-height: .93;
      }
      .intro { max-width: 345px; font-size: .9rem; line-height: 1.45; }
      .hero-meta { max-width: 330px; gap: 7px; margin-top: 13px; font-size: .76rem; line-height: 1.35; }
      .hero-meta-icon { width: 19px; height: 19px; }
      .hero-meta-icon svg { width: 18px; height: 18px; }
      .hero-meta-separator { margin: 0 4px; }
      .actions { margin-top: 18px; }
      .button { min-height: 48px; padding: 0 17px; }
      .event-bar {
        bottom: 0;
        width: calc(100% - 28px);
        min-height: 72px;
        grid-template-columns: 1fr;
        padding: 9px 9px 9px 16px;
        border-radius: 20px;
      }
      .event-bar .fact:nth-child(2), .event-bar .fact:nth-child(3) { display: none; }
      .fact { border: 0; padding: 0 10px 0 0; }
      .fact-icon { width: 26px; height: 26px; }
      .fact-value { font-size: .78rem; }
      .play-toggle { right: 24px; bottom: 54px; }
      .conference-story { padding: 100px 14px 72px; }
      .story-grid { grid-template-columns: 1fr; gap: 14px; }
      .story-intro { grid-column: auto; padding-top: 22px; }
      .story-intro h2 { font-size: 2.5rem; }
      .story-image-card { min-height: 420px; }
      .story-points { grid-template-columns: 1fr; }
      .why-section { padding: 100px 14px 72px; }
      .why-copy h2 { width: 100%; margin-top: 14px; font-size: clamp(2.25rem, 10.3vw, 2.6rem); }
      .why-copy > p { font-size: .95rem; }
      .why-highlights { grid-template-columns: 1fr; }
      .why-highlight { min-height: auto; }
      .why-visual { min-height: 500px; border-radius: 22px; }
      .why-caption { left: 14px; right: 14px; bottom: 14px; min-height: 0; display: grid; gap: 8px; padding: 16px; border-radius: 15px; }
      .programme-section, .speakers-section, .awards-section, .registration-section { padding-left: 14px; padding-right: 14px; }
      .flipbook-card { border-radius: 18px; }
      .agenda-day { grid-template-columns: 1fr; gap: 16px; }
      .agenda-sessions li { grid-template-columns: 76px 1fr; gap: 10px; }
      .tracks-band { margin-top: 56px; padding: 26px 20px; }
      .track-row { grid-template-columns: 1fr; gap: 10px; }
      .track-row > div { padding-left: 0; }
      .marquee { --wrap: calc(100vw - 28px); margin-top: 38px; }
      .speaker-carousel { --gap: 12px; --per-view: 2; }
      .speaker-card figcaption { padding: 12px; }
      .partners-grid { grid-template-columns: repeat(2, 1fr); margin-top: 38px; }
      .partners-grid div { height: 108px; }
      .partners-grid img { height: 64px; }
      .overview-section, .partners-section, .exhibition-section { padding-left: 14px; padding-right: 14px; }
      .exhibition-card { align-items: flex-end; min-height: 0; padding-top: 230px; border-radius: 22px; }
      .exhibition-bg { height: 300px; object-position: 60% center; }
      .exhibition-card::before { background: linear-gradient(180deg, rgba(6,27,22,0) 0, rgba(6,27,22,.6) 170px, #061b16 290px); }
      .exhibition-copy { padding: 0 22px 28px; }
      .exhibition-contact { display: flex; justify-content: center; }
      .exhibition-actions { flex-direction: column; align-items: stretch; }
      .exhibition-more { justify-content: center; }
      .overview-layout { grid-template-columns: 1fr; gap: 26px; }
      .overview-photo { min-height: 0; aspect-ratio: 1.8; }
      .overview-photo img { object-position: center 30%; }
      .overview-section h2 { margin-bottom: 20px; }
      .overview-day { padding-block: 16px; grid-template-columns: 34px 1fr 32px; }
      .overview-day time { font-size: 1.6rem; }
      .overview-day small { font-size: .82rem; }
      .awards-section { min-height: 690px; align-items: flex-start; }
      .awards-copy { width: 100%; }
      .award-ghost { top: auto; right: -85px; bottom: -235px; height: 86%; max-width: 90vw; transform: rotate(7deg); opacity: .16; }
      .award-meta { display: block; }
      .award-detail { margin-right: 0; padding-right: 0; }
      .award-detail + .award-detail { border-left: 0; border-top: 1px solid rgba(255,255,255,.14); padding-left: 0; }
      .register-band { padding: 30px 22px 0; border-radius: 24px 24px 0 0; gap: 26px; }
      .register-steps { margin-top: 24px; }
      /* Phones: the card runs edge to edge along the bottom of the band, so the widget fits. */
      .register-card { max-width: none; width: auto; margin: 0 -22px; padding: 26px 20px 28px; border-radius: 22px 22px 0 0; }
    }

    @media (max-height: 720px) and (min-width: 621px) {
      .content { top: calc(50% + 40px); }
      h1 { font-size: clamp(4.4rem, 8.5vw, 7.4rem); }
      .intro { line-height: 1.4; }
      .actions { margin-top: 16px; }
    }

    @media (prefers-reduced-motion: reduce) {
      .motion-ready .topbar,
      .motion-ready .media video,
      .motion-ready .eyebrow,
      .motion-ready .headline-line,
      .motion-ready .intro,
      .motion-ready .hero-meta,
      .motion-ready .actions,
      .motion-ready .event-bar,
      .motion-ready .play-toggle,
      .motion-ready .story-image-card.is-visible img { animation: none !important; }
    }
  </style>
@endpush

@section('content')
    <section class="hero-shell" aria-labelledby="hero-title">
      <div class="media" aria-hidden="true">
        <video id="hero-video" muted loop playsinline preload="metadata" poster="assets/nigerian-coastline-poster.jpg">
          <source src="https://videos.pexels.com/video-files/31661159/13489600_3840_2160_30fps.mp4" type="video/mp4">
        </video>
      </div>

      <header class="topbar">
        <a class="brand" href="#main" aria-label="Host Communities Development Conference 2027">
          <img src="assets/hcdc-2027.svg" width="1406" height="414" alt="HCDC 2027 — Host Communities Development Conference">
        </a>
        <nav class="nav nav-menu" aria-label="Primary navigation">
          <a href="#about">About</a>
          <a href="#programme">Programme</a>
          <a href="#speakers">Speakers</a>
          <a href="#exhibition">Exhibition</a>
          <a href="#awards">Awards</a>
          <a href="#partners">Partners</a>
          <a href="#registration">Registration</a>
        </nav>
      </header>

      <div class="content">
        <div class="eyebrow">Host Communities Development Conference · 2027</div>
        <h1 id="hero-title"><span class="headline-line headline-light">From Promise to</span> <span class="headline-line headline-gold">Prosperity</span></h1>
        <p class="intro">Celebrating HCDTs under the Petroleum Industry Act—and shaping a practical, inclusive road ahead for host communities.</p>
        <div class="hero-meta" role="group" aria-label="Conference date and venue">
          <span class="hero-meta-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6.75 3v2.25M17.25 3v2.25M3.75 8.25h16.5M5.25 4.5h13.5a1.5 1.5 0 0 1 1.5 1.5v13.5a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5V6a1.5 1.5 0 0 1 1.5-1.5Z"/></svg></span>
          <span><strong>6–8 April 2027</strong><span class="hero-meta-separator">·</span>Abuja Continental Hotel</span>
        </div>
        <div class="actions">
          <a class="button primary" href="https://babrochure.bcommz.com/embed/33eb00bc-43b2-4f86-bf41-4b8fead5d0bb" target="_blank" rel="noopener noreferrer">View programme</a>
          <a class="button" href="#about">Explore the event</a>
        </div>
      </div>

      <button class="play-toggle" type="button" aria-label="Pause background video" aria-pressed="false">
        <svg class="pause-icon" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M7 5h4v14H7zm6 0h4v14h-4z"/></svg>
      </button>

      <div class="event-bar" id="details">
        <div class="fact">
          <span class="fact-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6.75 3v2.25M17.25 3v2.25M3.75 8.25h16.5M5.25 4.5h13.5a1.5 1.5 0 0 1 1.5 1.5v13.5a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5V6a1.5 1.5 0 0 1 1.5-1.5Z"/></svg></span>
          <span class="fact-copy"><span class="fact-label">Conference dates</span><span class="fact-value">6–8 April 2027</span></span>
        </div>
        <div class="fact">
          <span class="fact-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.25 10.5c0 5.25-8.25 10.5-8.25 10.5S3.75 15.75 3.75 10.5a8.25 8.25 0 1 1 16.5 0Z"/><path d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg></span>
          <span class="fact-copy"><span class="fact-label">Venue</span><span class="fact-value">Abuja Continental Hotel</span></span>
        </div>
        <div class="fact">
          <span class="fact-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 21V5.25A2.25 2.25 0 0 1 6.75 3h7.5a2.25 2.25 0 0 1 2.25 2.25V21M3 21h18M8.25 7.5h.008v.008H8.25V7.5Zm0 3.75h.008v.008H8.25v-.008Zm0 3.75h.008v.008H8.25V15Zm4.5-7.5h.008v.008h-.008V7.5Zm0 3.75h.008v.008h-.008v-.008Zm0 3.75h.008v.008h-.008V15Z"/></svg></span>
          <span class="fact-copy"><span class="fact-label">Location</span><span class="fact-value">Wuse Zone 4 · Abuja</span></span>
        </div>
      </div>
    </section>

    <section class="conference-story" id="about" aria-labelledby="story-title">
      <div class="story-wrap">
        <div class="story-grid">
          <article class="story-intro">
            <span class="section-label from-left" data-reveal style="--delay:.02s">Why this gathering</span>
            <h2 id="story-title" class="from-left" data-reveal style="--delay:.08s">A clearer road from implementation to lasting impact.</h2>
            <p class="from-left" data-reveal style="--delay:.14s">The conference brings regulators, settlors, trustees, host communities and civil society into one shared space to examine implementation evidence, address persistent gaps and shape credible pathways beyond 2027.</p>
            <div class="story-points from-left" data-reveal style="--delay:.2s">
              <span class="story-point">Governance</span>
              <span class="story-point">Accountability</span>
              <span class="story-point">Inclusion</span>
              <span class="story-point">Sustainability</span>
            </div>
            <a class="story-link from-left" data-reveal style="--delay:.26s" href="https://babrochure.bcommz.com/embed/33eb00bc-43b2-4f86-bf41-4b8fead5d0bb" target="_blank" rel="noopener noreferrer">Read the draft programme</a>
          </article>

          <article class="story-image-card scale-in" data-reveal style="--delay:.08s">
            <img src="assets/host-community-canoe.jpg" alt="A girl in a red dress paddles a wooden canoe past homes in a waterside community" loading="lazy" style="object-position: 40% 58%">
            <div class="image-copy" data-reveal style="--delay:.28s">
              <span>Inside the programme</span>
              <h3>One room.<br>Many perspectives.</h3>
            </div>
          </article>

          <div class="story-side">
            <div class="quick-facts from-right" data-reveal style="--delay:.08s">
              <div class="quick-row" data-reveal style="--delay:.13s"><span>When</span><strong>6–8 April 2027</strong></div>
              <div class="quick-row" data-reveal style="--delay:.18s"><span>Where</span><strong>Abuja Continental Hotel</strong></div>
              <div class="quick-row" data-reveal style="--delay:.23s"><span>Format</span><strong>Plenaries, papers and roundtables</strong></div>
              <div class="quick-row" data-reveal style="--delay:.28s"><span>Focus</span><strong>The road beyond 2027</strong></div>
            </div>
            <article class="purpose-card from-right" data-reveal style="--delay:.18s">
              <small data-reveal style="--delay:.24s">The purpose</small>
              <p data-reveal style="--delay:.3s">Move from separate experiences to shared understanding—and from good intentions to practical commitments for host community development.</p>
              <a data-reveal style="--delay:.36s" href="https://babrochure.bcommz.com/embed/33eb00bc-43b2-4f86-bf41-4b8fead5d0bb" target="_blank" rel="noopener noreferrer">Explore all sessions</a>
            </article>
          </div>
        </div>
      </div>
    </section>

    <section class="why-section" id="overview" aria-labelledby="overview-title">
      <div class="why-wrap">
        <div class="why-grid">
          <article class="why-copy">
            <span class="section-kicker from-left" data-reveal>Conference at a glance</span>
            <h2 id="overview-title" class="from-left" data-reveal style="--delay:.06s"><span class="why-line">Three days in Abuja.</span><span class="why-line">One shared purpose.</span></h2>
            <p class="from-left" data-reveal style="--delay:.12s">From Tuesday 6 to Thursday 8 April 2027, the conference moves from opening and implementation evidence to focused technical sessions, practical commitments and recognition.</p>
            <p class="from-left" data-reveal style="--delay:.18s">Expect plenaries, parallel breakout sessions, technical papers, exhibitions, poster presentations and the Gala &amp; Awards Night—all at Abuja Continental Hotel.</p>
            <div class="why-highlights from-left" data-reveal style="--delay:.24s">
              <div class="why-highlight"><strong>Opening to deep dive</strong><span>Day 1 shares the evidence; Day 2 moves into six technical sessions.</span></div>
              <div class="why-highlight"><strong>Commitments &amp; celebration</strong><span>Day 3 closes with the communiqué, Gala and Awards Night.</span></div>
            </div>
          </article>

          <figure class="why-visual scale-in" data-reveal style="--delay:.1s">
            <img src="assets/gala-evening.jpg" alt="Conference hall prepared for technical sessions and plenaries" loading="lazy">
            <figcaption class="why-caption">
              <strong>Technical papers · plenaries · roundtables</strong>
              <span>6th–8th April 2027, Abuja</span>
            </figcaption>
          </figure>
        </div>
      </div>
    </section>

    <section class="programme-section" id="programme" aria-labelledby="programme-title">
      <div class="programme-wrap">
        <header class="programme-heading">
          <div class="from-left" data-reveal>
            <span class="section-kicker">The programme</span>
            <h2 id="programme-title">Three days.<br>One shared purpose.</h2>
          </div>
          <div class="from-right" data-reveal style="--delay:.08s">
            <p class="programme-lede">Explore the conversations, technical sessions and commitments shaping the next chapter of host community development—from implementation evidence to an actionable road beyond 2027.</p>
            <a class="programme-cta" href="https://babrochure.bcommz.com/embed/33eb00bc-43b2-4f86-bf41-4b8fead5d0bb" target="_blank" rel="noopener noreferrer">Open the full brochure ↗</a>
          </div>
        </header>

        <div class="programme-layout">
          <aside class="flipbook-column from-left" data-reveal style="--delay:.12s">
            <div class="flipbook-card">
              <div class="flipbook-frame">
                <iframe src="https://babrochure.bcommz.com/embed/33eb00bc-43b2-4f86-bf41-4b8fead5d0bb" title="Host Communities Development Conference — official programme" loading="lazy" allowfullscreen allow="fullscreen"></iframe>
              </div>
            </div>
          </aside>

          <div class="agenda-column">
            <div class="agenda-list">
          <article class="agenda-day" data-reveal style="--delay:.14s">
            <header class="agenda-head">
              <span class="agenda-date">Tuesday · 6 April</span>
              <h3>Day 1 · Opening</h3>
              <p class="agenda-theme">Set the tone. Share the evidence.</p>
            </header>
            <ol class="agenda-sessions">
              <li><time>10:00–11:45</time><span>Opening ceremony</span></li>
              <li><time>11:45–12:30</time><span>NUPRC HCDT Stewardship Report</span></li>
              <li><time>14:00–15:15</time><span>Plenary 1 · Six Years of HCDT Implementation</span></li>
              <li><time>15:30–17:00</time><span>HCDT Secretaries’ Roundtable</span></li>
            </ol>
          </article>

          <article class="agenda-day" data-reveal style="--delay:.2s">
            <header class="agenda-head">
              <span class="agenda-date">Wednesday · 7 April</span>
              <h3>Day 2 · Deep Dive</h3>
              <p class="agenda-theme">Move from plenary to practical detail.</p>
            </header>
            <ol class="agenda-sessions">
              <li><time>09:00–10:00</time><span>Plenary 2 · HCDT Implementation under the PIA</span></li>
              <li><time>10:15–12:15</time><span>Breakout Session 1</span></li>
              <li><time>12:45–13:45</time><span>Lunch, exhibition and poster viewing</span></li>
              <li><time>16:00–17:00</time><span>Plenary 3 · Governance, Transparency and Accountability</span></li>
            </ol>
          </article>

          <article class="agenda-day" data-reveal style="--delay:.24s">
            <header class="agenda-head">
              <span class="agenda-date">Thursday · 8 April</span>
              <h3>Day 3 · Commitments</h3>
              <p class="agenda-theme">Turn conversation into commitments.</p>
            </header>
            <ol class="agenda-sessions">
              <li><time>09:00–10:30</time><span>Plenary 4 · The Road Beyond 2027</span></li>
              <li><time>10:45–11:30</time><span>Report-back from the breakout halls</span></li>
              <li><time>11:30–12:30</time><span>Communiqué, closing remarks and vote of thanks</span></li>
              <li><time>19:00</time><span>Gala and Awards Night</span></li>
            </ol>
          </article>
            </div>
          </div>
        </div>

        <aside class="tracks-band" aria-labelledby="tracks-title" data-reveal>
          <div class="tracks-intro">
            <span class="section-kicker">Breakout sessions</span>
            <h3 id="tracks-title">Six sessions across three halls.</h3>
            <p>Each session runs for 120 minutes. Hall allocation remains tentative while papers are finalised.</p>
          </div>
          <div class="track-rows">
            <div class="track-row">
              <span>10:15</span>
              <div><strong>Main Hall · Inclusion: Prosperity for All</strong><small>Plenary-track breakout</small></div>
              <div><strong>Hall A · Governance &amp; Trustee Effectiveness<br>Hall B · Energy Security &amp; Transition</strong><small>Technical paper tracks</small></div>
            </div>
            <div class="track-row">
              <span>13:45</span>
              <div><strong>Main Hall · Sustainability: Sustaining the Promise</strong><small>Plenary-track breakout</small></div>
              <div><strong>Hall A · Delivering the Promise<br>Hall B · Climate Resilience &amp; Well-being</strong><small>Technical paper tracks</small></div>
            </div>
          </div>
        </aside>
      </div>
    </section>

    <section class="speakers-section" id="speakers" aria-labelledby="speakers-title">
      <div class="speakers-wrap">
        <header class="speakers-heading">
          <div class="from-left" data-reveal>
            <span class="section-kicker">HCDC 2027 speakers</span>
            <h2 id="speakers-title">Featured speakers</h2>
          </div>
          <p class="from-right" data-reveal style="--delay:.08s">Have evidence or practical lessons on host community development to share? <a href="{{ route('speaker.registration') }}">Apply to speak at HCDC 2027</a>.</p>
        </header>

        <section class="marquee speaker-carousel" aria-label="Speakers" tabindex="0" data-seconds-per-item="6">
          <div class="marquee-track">
            <figure class="speaker-card">
              <div class="speaker-photo"><img src="assets/nies/lokpobiri.jpg" alt="" loading="lazy"></div>
              <figcaption><h3>Sen. Heineken Lokpobiri</h3><p>Minister of State for Petroleum Resources (Oil)</p></figcaption>
            </figure>
            <figure class="speaker-card">
              <div class="speaker-photo"><img src="assets/nies/eyesan.jpg" alt="" loading="lazy"></div>
              <figcaption><h3>Mrs. Oritsemryiwa Eyesan</h3><p>Commission Chief Executive, NUPRC</p></figcaption>
            </figure>
            <figure class="speaker-card">
              <div class="speaker-photo"><img src="assets/nies/ojulari.jpg" alt="" loading="lazy"></div>
              <figcaption><h3>Engr. Bashir Bayo Ojulari</h3><p>Group CEO, NNPC</p></figcaption>
            </figure>
            <figure class="speaker-card">
              <div class="speaker-photo"><img src="assets/nies/verheijen.jpg" alt="" loading="lazy"></div>
              <figcaption><h3>Mrs. Olu Arowolo Verheijen</h3><p>Special Adviser to the President on Energy</p></figcaption>
            </figure>
            <figure class="speaker-card">
              <div class="speaker-photo"><img src="assets/nies/ogbe.jpg" alt="" loading="lazy"></div>
              <figcaption><h3>Engr. Felix Omatsola Ogbe</h3><p>Executive Secretary, NCDMB</p></figcaption>
            </figure>
            <figure class="speaker-card">
              <div class="speaker-photo"><img src="assets/nies/omogiafo.jpg" alt="" loading="lazy"></div>
              <figcaption><h3>Dr. Owen D. Omogiafo, OON</h3><p>President and Group CEO, Transcorp Group</p></figcaption>
            </figure>
          </div>
        </section>
      </div>
    </section>
      </div>
    </section>

    <section class="exhibition-section" id="exhibition" aria-labelledby="exhibition-title">
      <div class="speakers-wrap">
        <div class="exhibition-card scale-in" data-reveal>
          <img class="exhibition-bg" src="assets/exhibition-booth.webp" width="1672" height="941" alt="" loading="lazy">
          <div class="exhibition-copy">
            <span class="section-kicker">Exhibition</span>
            <h2 id="exhibition-title">Explore the exhibition.</h2>
            <p>Meet the operators, regulators, trustees and development partners working with host communities. The exhibition opens on 6 April at the Abuja Continental Hotel, with 44 stands around the session halls.</p>
            <div class="exhibition-actions">
              <a class="exhibition-contact" href="{{ route('exhibition') }}">Explore the exhibition <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16m-7-7 7 7-7 7"/></svg></a>
              <a class="exhibition-more" href="{{ route('exhibition') }}#exhibit">Want to exhibit?</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="awards-section" id="awards" aria-labelledby="awards-title">
      <img class="award-ghost" src="assets/award-trophy-cutout.png" alt="">
      <div class="awards-wrap">
        <div class="awards-copy from-left" data-reveal>
          <span class="section-kicker">Gala &amp; awards</span>
          <h2 id="awards-title">An evening for excellence.</h2>
          <p>Celebrate outstanding contributions to host community development and recognise the technical papers advancing practical, evidence-led progress.</p>
          <div class="award-meta">
            <div class="award-detail"><span>Date &amp; time</span><strong>Thursday, 8 April · 19:00</strong></div>
            <div class="award-detail"><span>Venue</span><strong>Banquet Hall · Abuja Continental Hotel</strong></div>
          </div>
          <a class="award-link" href="#programme">Explore the final day</a>
        </div>
      </div>
    </section>

    <section class="partners-section" id="partners" aria-labelledby="partners-title">
      <div class="speakers-wrap">
        <header class="speakers-heading">
          <div class="from-left" data-reveal>
            <span class="section-kicker">Partners &amp; sponsors</span>
            <h2 id="partners-title">Prospective partners</h2>
          </div>
          <p class="from-right" data-reveal style="--delay:.08s">Organisations committed to sustainable development in host communities. HCDC 2027 partnerships are being confirmed; <a href="{{ route('exhibition') }}">talk to us about partnering</a>.</p>
        </header>

        <div class="partners-grid">
            <div><img src="assets/nies/nnpc.png" alt="NNPC" loading="lazy"></div>
            <div><img src="assets/nies/nuprc.jpg" alt="NUPRC" loading="lazy"></div>
            <div><img src="assets/nies/ncdmb.jpg" alt="NCDMB" loading="lazy"></div>
            <div><img src="assets/nies/nlng.jpg" alt="NLNG" loading="lazy"></div>
            <div><img src="assets/nies/chevron.png" alt="Chevron" loading="lazy"></div>
            <div><img src="assets/nies/totalenergies.jpg" alt="Total Energies" loading="lazy"></div>
            <div><img src="assets/nies/seplat.jpg" alt="Seplat" loading="lazy"></div>
            <div><img src="assets/nies/oando.png" alt="OANDO" loading="lazy"></div>
            <div><img src="assets/nies/renaissance.png" alt="Renaissance" loading="lazy"></div>
            <div><img src="assets/nies/exxonmobil.jpg" alt="ExxonMobil" loading="lazy"></div>
            <div><img src="assets/nies/heirs.png" alt="Heirs Energies" loading="lazy"></div>
            <div><img src="assets/nies/aradel.png" alt="aradel Holdings" loading="lazy"></div>
        </div>
      </div>
    </section>

    <section class="registration-section" id="registration" aria-labelledby="registration-title">
      <div class="registration-wrap register-band">
        <div class="from-left" data-reveal>
          <span class="section-kicker">Registration</span>
          <h2 id="registration-title">Be part of the road ahead.</h2>
          <p>Received a registration code from the organisers? Enter it to confirm your place and complete your delegate details.</p>
          <ol class="register-steps">
            <li>Enter the code from your invitation</li>
            <li>Confirm your delegate details</li>
            <li>Get your QR code by email</li>
          </ol>
        </div>
        @php $codeError = $errors->first('code'); @endphp
        <form class="register-card from-right" data-reveal style="--delay:.08s" action="{{ route('registration.code') }}" method="POST" aria-labelledby="code-card-title" novalidate data-code-form>
          @csrf
          <small>Registration code</small>
          <strong id="code-card-title">Complete your registration</strong>
          <label class="code-label" for="reg-code">Code from your invitation</label>
          <input class="code-input" id="reg-code" name="code" value="{{ old('code') }}" placeholder="e.g. HCDC-XXXXX" autocomplete="off" autocapitalize="characters" spellcheck="false" required aria-describedby="reg-code-error" @if ($codeError) aria-invalid="true" @endif>
          <p class="code-error" id="reg-code-error" role="alert" @unless ($codeError) hidden @endunless>{{ $codeError }}</p>
          @include('partials.captcha')
          <button class="register-pill" type="submit" data-loading-text="Checking code…">Continue <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16m-7-7 7 7-7 7"/></svg></button>
          <p class="code-help">No code yet? Registration details will be announced by the organisers.</p>
        </form>
      </div>
    </section>
@endsection

@push('scripts')
  <script>
    // Registration code card: checks the code and the reCAPTCHA, then opens the details step.
    (() => {
      const form = document.querySelector('[data-code-form]');
      if (!form || !window.HCDC) return;
      const input = form.querySelector('#reg-code');
      const error = form.querySelector('#reg-code-error');
      const button = form.querySelector('[type="submit"]');
      const say = (message) => {
        error.textContent = message || '';
        error.hidden = !message;
        if (message) input.setAttribute('aria-invalid', 'true'); else input.removeAttribute('aria-invalid');
      };
      input.addEventListener('input', () => { if (!error.hidden) say(''); });
      form.addEventListener('submit', (event) => {
        event.preventDefault();
        if (form.dataset.sending) return;
        if (!input.value.trim()) { say('Enter the registration code from your invitation.'); input.focus(); return; }
        if (!HCDC.captcha.ok(form)) return;
        form.dataset.sending = '1';
        HCDC.working(button, HCDC.send(form.action, { body: new FormData(form) })).then((result) => {
          if (result.ok && result.data.redirect) {
            HCDC.loading(button, 15000);
            window.location.assign(result.data.redirect);
            return;
          }
          delete form.dataset.sending;
          const errors = result.data.errors || {};
          HCDC.captcha.reset(form);
          if (errors['g-recaptcha-response']) HCDC.captcha.note(form, errors['g-recaptcha-response'][0]);
          else { say(errors.code ? errors.code[0] : result.data.message); input.focus(); }
        });
      });
    })();

    const video = document.getElementById('hero-video');
    const toggle = document.querySelector('.play-toggle');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    function setButton(paused) {
      toggle.setAttribute('aria-pressed', String(paused));
      toggle.setAttribute('aria-label', paused ? 'Play background video' : 'Pause background video');
      toggle.innerHTML = paused
        ? '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="m8 5 11 7-11 7z"/></svg>'
        : '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M7 5h4v14H7zm6 0h4v14h-4z"/></svg>';
    }

    if (reduceMotion.matches) {
      video.pause();
      setButton(true);
    } else {
      video.play().catch(() => setButton(true));
    }

    toggle.addEventListener('click', () => {
      if (video.paused) {
        video.play();
        setButton(false);
      } else {
        video.pause();
        setButton(true);
      }
    });

    const marquees = Array.from(document.querySelectorAll('.marquee'));
    // Each loop slides the row left by exactly one set of items, measured in pixels from the
    // first item to its first copy, then restarts on the copy that now sits in the same place.
    // (Sliding by half the track's width overshot in Safari, which sizes the track wider than
    // its items, so the row ran out and left a blank band before jumping back.)
    function measureMarquee(marquee) {
      const track = marquee.querySelector('.marquee-track');
      const firstCopy = track.querySelector(':scope > [aria-hidden="true"]');
      const distance = `${track.firstElementChild.getBoundingClientRect().left - firstCopy.getBoundingClientRect().left}px`;
      if (marquee.style.getPropertyValue('--marquee-distance') === distance) return;
      marquee.style.setProperty('--marquee-distance', distance);
      // Restart the animation so every browser picks up the new distance.
      marquee.classList.remove('is-running');
      void track.offsetWidth;
      marquee.classList.add('is-running');
    }
    function startMarquee(marquee) {
      if (reduceMotion.matches || marquee.classList.contains('is-running')) return;
      const track = marquee.querySelector('.marquee-track');
      const items = Array.from(track.children);
      const first = items[0];
      const last = items[items.length - 1];
      const gap = parseFloat(getComputedStyle(track).columnGap) || 0;
      const setWidth = last.offsetLeft + last.offsetWidth + gap - first.offsetLeft;
      // Enough copies that the row never runs out while one set slides past; screen readers and Tab skip them.
      const copies = Math.max(1, Math.ceil(marquee.clientWidth / setWidth));
      for (let i = 0; i < copies; i++) {
        items.forEach((item) => {
          const copy = item.cloneNode(true);
          copy.setAttribute('aria-hidden', 'true');
          copy.inert = true;
          track.append(copy);
        });
      }
      marquee.style.setProperty('--marquee-duration', `${items.length * Number(marquee.dataset.secondsPerItem || 5)}s`);
      marquee.scrollLeft = 0;
      measureMarquee(marquee);
    }
    function stopMarquee(marquee) {
      marquee.querySelectorAll('.marquee-track > [aria-hidden="true"]').forEach((copy) => copy.remove());
      marquee.style.removeProperty('--marquee-distance');
      marquee.classList.remove('is-running');
    }
    reduceMotion.addEventListener('change', () => marquees.forEach(reduceMotion.matches ? stopMarquee : startMarquee));
    marquees.forEach(startMarquee);
    let marqueeResize;
    window.addEventListener('resize', () => {
      clearTimeout(marqueeResize);
      marqueeResize = setTimeout(() => marquees.filter((m) => m.classList.contains('is-running')).forEach(measureMarquee), 200);
    });
  </script>
@endpush
