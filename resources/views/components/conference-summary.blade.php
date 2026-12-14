<dialog id="conference-summary" aria-labelledby="conference-summary-title">
  <button type="button" class="summary-close" aria-label="Close summary">&times;</button>
  <div class="summary-scroll" tabindex="0" autofocus>
    <img src="{{ Storage::url('img/banner web-01.jpg') }}" alt="SIRHCM 2026 conference banner">
    <article>
      <h2 id="conference-summary-title">SIRHCM 2026 Summary</h2>
      <p><strong>By the Organizing Committee of SIRHCM 2026</strong></p>
      <h3>SIRHCM 2026 – ADVANCING INTERVENTIONAL RADIOLOGY THROUGH INNOVATION AND COLLABORATION</h3>
      <p>The Society of Interventional Radiology Annual Scientific Meeting (SIRHCM 2026), incorporating the 2nd Ho Chi Minh City Interventional Radiology Scientific Conference, was successfully held in Vung Tau, Vietnam, from October 16 to 17, 2026. Hosted at the Pullman Vung Tau Hotel, the two-day conference brought together leading experts, physicians, researchers, and healthcare professionals to exchange scientific knowledge, share clinical experiences, and explore the latest advancements in interventional radiology.</p>
      <p>SIRHCM 2026 served as an important academic platform for strengthening professional connections and promoting the development of interventional radiology in Vietnam. Beyond its scientific significance, the conference provided valuable opportunities for networking, international collaboration, and the exchange of innovative ideas among medical professionals and industry partners.</p>
      <h3>Conference Highlights</h3>
      <p>The conference featured a comprehensive scientific program designed to address current developments, emerging technologies, and practical applications in interventional radiology. Through scientific presentations, expert discussions, and clinical experience sharing, participants had the opportunity to gain valuable insights into the evolving landscape of minimally invasive image-guided procedures.</p>
      <p>The scientific sessions provided a platform for specialists to present their research findings, discuss challenging clinical cases, exchange practical knowledge, and explore innovative approaches to improving patient care and treatment outcomes.</p>
      <p>In particular, the conference emphasized the importance of multidisciplinary collaboration, technological innovation, and the continuous advancement of interventional radiology techniques. These discussions highlighted the growing role of image-guided interventions in modern medicine and their contribution to improving the quality and effectiveness of healthcare services.</p>
      <p>The meeting also created opportunities for meaningful interaction between medical experts, healthcare institutions, and industry representatives. These exchanges helped strengthen professional relationships and encouraged further cooperation in research, education, and the application of advanced medical technologies.</p>
      <p>Beyond the academic program, SIRHCM 2026 provided a welcoming environment for delegates to connect and build lasting professional relationships. The Gala Dinner offered a memorable occasion for participants, invited speakers, and partners to celebrate the achievements of the interventional radiology community in a warm and friendly atmosphere.</p>
      <p>The Organizing Committee believes that SIRHCM 2026 has made a meaningful contribution to the continued development of interventional radiology in Ho Chi Minh City and throughout Vietnam. The knowledge, clinical insights, and professional connections established during the conference will serve as valuable foundations for future academic activities and international cooperation.</p>
      <p>We sincerely thank all distinguished speakers, delegates, sponsors, exhibitors, and partners for their valuable contributions and participation in making SIRHCM 2026 a success.</p>
      <p>We look forward to welcoming everyone to future SIRHCM scientific meetings as we continue working together to advance interventional radiology, promote medical innovation, and improve patient care.</p>
    </article>
  </div>
</dialog>

@push('scripts')
<script>
  (() => {
    const dialog = document.getElementById('conference-summary');
    const key = 'sirhcm2026-summary-dismissed';
    try {
      if (sessionStorage.getItem(key)) return;
    } catch {}

    dialog.querySelector('.summary-close').addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', event => {
      if (event.target === dialog) dialog.close();
    });
    dialog.addEventListener('close', () => {
      try { sessionStorage.setItem(key, '1'); } catch {}
    });
    dialog.showModal();
  })();
</script>
@endpush
