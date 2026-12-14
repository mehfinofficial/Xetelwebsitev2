<?php /* Riya, the Xetel assistant (rule-based, no AI). Include once per page, after bottom-nav.php.
   Set $activePage ('home','softwares','pricing','updates') first; Riya changes her opening and options to match.
   Also load css/riya.css in <head> and js/riya.js after js/main.js. */
require __DIR__ . '/riya-data.php';
$riyaImg = 'assets/images/riya-avatar-3.png';
?>
  <script type="application/json" id="riyaData"><?= json_encode($riyaConfig, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>

  <div class="rya" id="riya" data-page="<?= htmlspecialchars($riyaPage, ENT_QUOTES, 'UTF-8') ?>">
    <p class="rya-nudge" id="riyaNudge" hidden>
      <button type="button" class="rya-nudge-btn" id="riyaNudgeBtn"><?= htmlspecialchars($riyaConfig['nudge'], ENT_QUOTES, 'UTF-8') ?></button>
    </p>

    <button type="button" class="rya-launch" id="riyaLaunch" aria-haspopup="dialog" aria-expanded="false" aria-controls="riyaPanel" aria-label="Chat with Riya">
      <span class="rya-av"><img src="<?= $riyaImg ?>" alt="" width="52" height="52" decoding="async" onerror="this.remove()"><i class="rya-dot" aria-hidden="true"></i><b class="rya-badge" id="riyaBadge" aria-hidden="true" hidden>1</b></span>
      <span class="rya-launch-txt">Ask Riya</span>
    </button>

    <section class="rya-panel" id="riyaPanel" role="dialog" aria-labelledby="riyaTitle" inert>
      <header class="rya-head">
        <span class="rya-av rya-av--lg"><img src="<?= $riyaImg ?>" alt="" width="44" height="44" decoding="async" onerror="this.remove()"><i class="rya-dot" aria-hidden="true"></i></span>
        <div class="rya-who">
          <h2 id="riyaTitle">Riya</h2>
        </div>
        <button type="button" class="rya-ibtn" id="riyaRestart" aria-label="Start over"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12a8 8 0 1 0 2.5-5.8"/><path d="M4 4v4.5h4.5"/></svg></button>
        <button type="button" class="rya-ibtn" id="riyaClose" aria-label="Close chat"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
      </header>

      <div class="rya-log" id="riyaLog" role="log" aria-live="polite" aria-relevant="additions"></div>

      <form class="rya-form" id="riyaForm" autocomplete="off">
        <input type="text" id="riyaInput" maxlength="120" placeholder="Ask about Xetel, pricing, demo…" aria-label="Type your question" enterkeyhint="send">
        <button type="submit" class="rya-send" aria-label="Send"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V6M6.5 11.5L12 6l5.5 5.5"/></svg></button>
      </form>
      <p class="rya-foot">Riya is an automated assistant. Need a person? Call <a href="tel:<?= $riyaPhone ?>"><?= $riyaPhoneUi ?></a></p>
    </section>
  </div>