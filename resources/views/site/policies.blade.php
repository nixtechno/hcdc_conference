@extends('site.layout')

{{-- Terms and Conditions, Data Protection and Cookie policies on one page (/policies), adapted
     from the NIES booking terms and privacy policy for HCDC 2027. --}}
@section('title', 'Policies · HCDC 2027')
@section('description', 'Terms and Conditions, Data Protection Policy and Cookie Policy for the Host Communities Development Conference 2027.')

@push('styles')
<style>
  .policy-nav { display: flex; flex-wrap: wrap; gap: 8px; margin: 26px 0 8px; padding: 0; list-style: none; }
  .policy-nav a { display: inline-flex; align-items: center; min-height: 40px; padding: 0 16px; border: 1px solid #d3d9d2; border-radius: 999px; color: var(--green); font-size: .86rem; font-weight: 700; text-decoration: none; }
  .policy-nav a:hover { border-color: var(--green); background: #f3f6f2; }
  .policy { padding-top: 44px; scroll-margin-top: 90px; }
  .policy + .policy { margin-top: 44px; border-top: 1px solid var(--rule); }
  .policy h2 { margin: 0 0 6px; font: 600 clamp(1.5rem, 2.6vw, 1.9rem)/1.15 var(--serif); }
  .policy .updated { margin: 0 0 22px; color: var(--muted); font-size: .8rem; }
  .policy h3 { margin: 28px 0 8px; font-size: 1rem; font-weight: 800; }
  .policy p, .policy li { color: #34423c; font-size: .94rem; line-height: 1.7; }
  .policy p { margin: 0 0 12px; }
  .policy ol, .policy ul { margin: 0 0 12px; padding-left: 20px; }
  .policy li { margin-bottom: 6px; }
  .policy table { width: 100%; margin: 8px 0 16px; border-collapse: collapse; font-size: .88rem; }
  .policy th, .policy td { padding: 10px 10px 10px 0; border-bottom: 1px solid var(--rule); text-align: left; vertical-align: top; }
  .policy th { color: var(--muted); font-size: .76rem; font-weight: 800; text-transform: uppercase; letter-spacing: .05em; }
  .policy td code { font-size: .84rem; }
  .policy .reset-cookies { margin-top: 6px; }
  @media (max-width: 620px) { .policy table, .policy thead, .policy tbody, .policy tr, .policy th, .policy td { display: block; } .policy thead { display: none; } .policy tr { padding: 10px 0; border-bottom: 1px solid var(--rule); } .policy td { padding: 2px 0; border: 0; } }
</style>
@endpush

@section('content')
  <section class="plain-page" aria-labelledby="policies-title">
    <div class="plain-inner">
      <ol class="plain-crumbs">
        <li><a href="{{ url('/') }}">Home</a></li>
        <li aria-current="page">Policies</li>
      </ol>
      <h1 id="policies-title">Policies</h1>
      <p class="plain-lede">The terms that apply to taking part in the Host Communities Development Conference 2027, how we handle your personal data, and the cookies this website uses.</p>
      <ul class="policy-nav" aria-label="On this page">
        <li><a href="#terms">Terms and Conditions</a></li>
        <li><a href="#data-protection">Data Protection Policy</a></li>
        <li><a href="#cookies">Cookie Policy</a></li>
      </ul>

      {{-- ------------------------------------------------------------------ Terms --}}
      <section class="policy" id="terms" aria-labelledby="terms-title">
        <h2 id="terms-title">Terms and Conditions</h2>
        <p class="updated">Host Communities Development Conference 2027 · full booking terms and conditions</p>

        <h3>1. Definitions</h3>
        <ol>
          <li><b>The Event:</b> the Host Communities Development Conference 2027 (HCDC 2027), 6–8 April 2027, Abuja Continental Hotel, Abuja.</li>
          <li><b>Ownership:</b> the Event is the property of the Host Community Development Forum.</li>
          <li><b>Organiser:</b> the Event is organised on behalf of the Host Community Development Forum by the HCDC 2027 Organising Committee, with Brevity Anderson as event producers. When used, the term also includes assigns and successors.</li>
          <li><b>Exhibitors:</b> any person, company or organisation, and the staff or agents of that company, taking up display space at the Event.</li>
          <li><b>Venue:</b> the location of the Event.</li>
          <li><b>Sponsor:</b> any company booking a branding opportunity at the Event.</li>
          <li><b>Participant:</b> an attendee at the Event; where the context allows, the term includes speakers, delegates, exhibitors and sponsors.</li>
          <li><b>Contract:</b> these terms, together with the registration, speaker application or stand request form by which an attendee confirms their participation at the Event.</li>
        </ol>

        <h3>2. Contract</h3>
        <ol>
          <li>To confirm participation at the Event in whatever capacity, a contract must be submitted to the Organiser. A contract submitted electronically through this website, or in hard copy to the Organiser, is binding confirmation of the participant’s undertaking to pay in full any amount prescribed for the level of participation selected. It is also confirmation of acceptance of these terms and conditions in their entirety, including the regulations in the participants’ manual and any reasonable instructions subsequently issued by the Organiser, including regulations of the local authority applicable to the Event and regulations set out by the Event, including but not limited to security, health and safety, fire and traffic. By submitting the form, the participant acknowledges that they have understood and accepted these terms. Forms submitted do not require a signature.</li>
          <li>Where a potential participant provisionally reserves a particular participation option or exhibition space, the Organiser reserves the right to offer that space or option to another participant should the first enquirer not confirm the booking or fail to pay any prescribed fee on demand.</li>
        </ol>

        <h3>3. Payment terms</h3>
        <ol>
          <li>Where a fee applies, such as for exhibition space or sponsorship, full payment is due on submission of the booking to the Organiser. The Organiser reserves the right to deny access to any registrant who, at the time of the Event, has not paid the prescribed fees in full. The participant acknowledges that submitting the booking is a demonstration of ability and intent to make full payment. The Organiser further reserves the right to demand full payment should the registrant not attend the Event for any reason whatsoever, if they have not taken the appropriate steps to cancel in accordance with these terms and conditions.</li>
          <li>The Organiser reserves the right to charge a monthly interest of 0.5% on all outstanding payments after 60 days of invoice issuance. VAT is chargeable on the total sum agreed and will be shown on all invoices.</li>
        </ol>

        <h3>4. Health and safety</h3>
        <ol>
          <li>It is the responsibility of the Exhibitor to ensure that their staff and any supplier or contractor working on their behalf are familiar with and abide by any health and safety regulations in force at the Venue. The Exhibitor is responsible for the health and safety of their stand during installation, use and dismantling.</li>
          <li>To create and maintain a safe environment at all times, all Exhibitors and contractors must follow reasonable instructions from the Organiser and/or the Venue.</li>
        </ol>

        <h3>5. Participant identification</h3>
        <ol>
          <li>All participants must wear the identification badge issued by the Organiser at all times, both for security reasons and for ease of identification. Badges are printed at the accreditation desk from the QR code sent to each participant after registration.</li>
        </ol>

        <h3>6. Security and insurance</h3>
        <ol>
          <li>The Organiser will take reasonable steps to secure the Venue. However, each Exhibitor is responsible for the security and insurance of their own display and its contents.</li>
        </ol>

        <h3>7. Exhibition floor plan</h3>
        <ol>
          <li>The Participant and the Organiser will agree an allocated exhibition space in advance. The Participant acknowledges that the Organiser reserves the right to amend the layout of the exhibition at any time and in any respect where the Organiser considers it expedient to do so.</li>
          <li>A Participant may request a particular exhibition space. Requests for a location will be taken into account where possible but cannot be guaranteed.</li>
          <li>Exhibition displays must remain within the allocated floor space.</li>
        </ol>

        <h3>8. Breakdown</h3>
        <ol>
          <li>No items may be removed and no display breakdown may begin before the official closing time of the exhibition, except where this has been agreed in advance, and then it must be carried out in a manner that does not disrupt other attendees.</li>
          <li>Any Exhibitor failing to vacate the Venue of their stand and all other items by the prescribed times will be liable to pay any penalties imposed by the Venue.</li>
        </ol>

        <h3>9. Cancellation</h3>
        <ol>
          <li>All cancellations must be submitted in writing to the Organiser.</li>
          <li>Cancellations made up to two calendar months (four calendar months for Sponsors) before the Event start date qualify for a 50% refund of any fees paid, excluding bank charges. Cancellations after that date will not attract a refund. Participants may, however, accept credit notes for subsequent editions of the Event or name a substitute.</li>
        </ol>

        <h3>10. Stand fittings</h3>
        <ol>
          <li>All materials and stand fittings must be non-flammable or treated with a fire-proofing solution so as to comply with all relevant safety requirements.</li>
        </ol>

        <h3>11. Damage</h3>
        <ol>
          <li>Exhibitors shall not cause any damage to the Venue and shall make good any such damage at their own expense.</li>
        </ol>

        <h3>12. Bankruptcy or liquidation</h3>
        <ol>
          <li>If a participant becomes bankrupt or insolvent, enters into liquidation, or has a receiver, administrator or trustee appointed over any of its assets, the Organiser shall be at liberty to terminate the contract with the participant immediately, and the cancellation terms in clause 9.2 shall apply.</li>
        </ol>

        <h3>13. Force majeure</h3>
        <ol>
          <li>The Organiser will not be responsible or liable for loss, damage or delay resulting from acts of war, civil commotion, strikes or lockouts, default or failure of suppliers, government action, military activity, act of God, fire, flood or any other circumstances beyond the Organiser’s control which make it impossible or inadvisable for the Event to be held at the time or place advertised. If this occurs, the Organiser has the right to reschedule the Event to an alternative date and venue. The participant acknowledges that the Organiser will have suffered loss as a result and waives all claims for damages or compensation. Monies paid to the Organiser in connection with the Event will remain the property of the Organiser.</li>
          <li>Exhibitors are recommended to take out appropriate insurance against cancellation.</li>
        </ol>

        <h3>14. General</h3>
        <ol>
          <li>Each participant is deemed to have full knowledge of these terms and conditions and is bound by them in all respects.</li>
          <li>Passports and visas: the Organiser will assist participants with their visa invitation process to attend the Event. The Organiser is not liable for any damages resulting from participants not obtaining entry clearance due to decisions made by the Nigerian authorities, delays in receiving applications and feedback from those authorities, or inaccurate information supplied by participants. A participant who fails to obtain a visa remains liable for any money owed under the Event contract.</li>
          <li>The participant acknowledges and agrees that the Organiser will not be liable for any loss or damage incurred by the participant as a result of the actions or omissions of freight shipment contractors, the theft or loss of equipment or personal effects, or any other activities that have been sub-contracted by the Organiser.</li>
          <li>The rights of an Exhibitor are not assignable to any other firm or person, and no Exhibitor may assign their space or sublet the whole or any part of the space contracted for.</li>
          <li>Exhibitors shall not obstruct the view of adjoining exhibits, nor operate their exhibit in any manner objectionable to other Exhibitors. All lighting within an exhibit must be arranged and operated so as not to distract adjacent exhibits. Sound devices operated in a manner objectionable to the Organiser are prohibited. Any unusual marketing or promotional activity, for example awards, raffles or any activity that requires other participants to assemble at the Exhibitor’s stand at a particular time, or which runs at the same time as the main activities of the Event, must be approved in advance by the Organiser.</li>
          <li>In publishing the Event catalogue, booth profiles or other materials, the Organiser, its agents and employees will not be responsible for any errors or omissions in copy prepared and submitted by an advertiser or participant.</li>
          <li>Where a stand share has been approved in advance by the Organiser, the participant shall notify the Organiser of the name of each stand sharer. The participant shall thereafter act as agent for each stand sharer, who shall be bound by the same rules and regulations. If any stand sharer fails or neglects to comply with these rules and regulations or otherwise defaults on its obligations, the participant, as principal, shall be liable for all losses, liabilities and costs incurred by the Organiser arising from that non-compliance or default.</li>
          <li>Where applicable, participants agree to submit their logos, descriptions and other marketing materials in the format and within the time prescribed by the Organiser, and will not hold the Organiser accountable should there be a default.</li>
        </ol>
      </section>

      {{-- ------------------------------------------------------------------ Data protection --}}
      <section class="policy" id="data-protection" aria-labelledby="data-title">
        <h2 id="data-title">Data Protection Policy</h2>
        <p class="updated">How HCDC 2027 collects and uses your personal data</p>

        <p>HCDC 2027 complies with applicable data protection laws, including the Nigeria Data Protection Act 2023 and, where it applies, the GDPR, in collecting and processing your data.</p>

        <h3>What we collect</h3>
        <p>The details you give us when you register, apply to speak, request a stand or claim a stand: your name, title, gender, designation, organisation, email address, location and, if you choose to give them, your street address and social media handles. Speaker applications also include a biography, photo and talk proposal.</p>

        <h3>How we use it</h3>
        <p>HCDC 2027 collects and processes data for the purposes of fulfilling your registration, printing your badge, managing the programme and exhibition, analysing how this site performs and is used, and telling you about future related HCDC events.</p>

        <h3>Exhibitors and your badge</h3>
        <p>Your badge carries a QR code. By letting an exhibitor scan your badge at their stand, you consent to that exhibiting company receiving your name, designation, organisation, email address and phone number, so they can follow up with you. Exhibitors can only see visitors whose badges they have scanned.</p>

        <h3>Who else sees it</h3>
        <p>Your details are available to the HCDC 2027 Organising Committee and the event producers, Brevity Anderson, to run the Event. We do not sell your personal data. Speakers who are accepted onto the programme may have their name, photo, organisation and biography published on this website.</p>

        <h3>How long we keep it</h3>
        <p>We keep registration and exhibition records for as long as needed to run the Event and related HCDC events, and to meet our legal obligations.</p>

        <h3>Your rights</h3>
        <p>All users maintain the right to access, correct and erase their personal data, and can withdraw their consent at any time. To make a request, contact the organisers at <a href="mailto:info@brevityanderson.com">info@brevityanderson.com</a> and quote your registration code if you have one.</p>
      </section>

      {{-- ------------------------------------------------------------------ Cookies --}}
      <section class="policy" id="cookies" aria-labelledby="cookies-title">
        <h2 id="cookies-title">Cookie Policy</h2>
        <p class="updated">The cookies and similar storage this website uses</p>

        <p>Cookies are small files a website stores in your browser. We use them to keep forms secure, keep you signed in to the exhibitor portal, and remember your choices. We don’t use advertising cookies.</p>

        <table>
          <thead><tr><th scope="col">Name</th><th scope="col">What it’s for</th><th scope="col">How long</th></tr></thead>
          <tbody>
            <tr><td><code>{{ config('session.cookie') }}</code></td><td>Essential. Keeps your progress through forms such as registration.</td><td>{{ config('session.lifetime') }} minutes, or until you close the browser</td></tr>
            <tr><td><code>XSRF-TOKEN</code></td><td>Essential. Protects forms against cross-site request forgery.</td><td>Same as above</td></tr>
            <tr><td><code>hcdc_exhibitor</code></td><td>Essential, exhibitors only. Keeps you signed in to the exhibitor portal on your phone.</td><td>30 days, or until you sign out</td></tr>
            <tr><td>Google reCAPTCHA</td><td>Essential. Set by Google on pages with the “I’m not a robot” check, to stop automated abuse of our forms. See <a href="https://policies.google.com/privacy" target="_blank" rel="noopener">Google’s privacy policy</a>.</td><td>Set by Google</td></tr>
          </tbody>
        </table>

        <h3>Storage in your browser</h3>
        <p>We also keep a few things in your browser’s local storage: your cookie choice, and, in the exhibitor portal, badge scans waiting to sync when you’re offline. They never leave your device until they sync.</p>

        <h3>Your choices</h3>
        <p>The essential cookies above are needed for the site to work, so they are set whatever you choose in the cookie banner. You can block or delete cookies in your browser settings, but forms and the exhibitor portal may then stop working.</p>
        <button class="button-ghost reset-cookies" type="button" data-cookie-reset>Change my cookie choice</button>
      </section>
    </div>
  </section>
@endsection
