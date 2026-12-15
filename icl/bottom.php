<?php
  $gameSettings = $core->getAllG($core->user, 'settings') ?: [];
  $compactBottomMenu = !empty($gameSettings['bottom_list']);
  $clubPlusBadge = false;
  $userClubBottom = null;
  if ((int)$core->user['level'] >= 5) {
    $bmClubModel = new \core\Club();
    $userClubBottom = $bmClubModel->getUserClub((int)$core->user['id']);
    if ($userClubBottom) {
      $lastReadClubChat = (int)($gameSettings['club_chat_read'] ?? 0);
      $clubPlusBadge = $bmClubModel->hasUnreadClubChat((int)$userClubBottom['id'], $lastReadClubChat);
      if (!$clubPlusBadge && (int)$userClubBottom['user_role'] >= \core\Club::ROLE_CURATOR) {
        $clubPlusBadge = $bmClubModel->getPendingRequestsCount((int)$userClubBottom['id']) > 0;
      }
    }
  }
  $petPlusBadge = $mess->getUnreadCount((int)$core->user['id']) > 0;
  $clubHref = $userClubBottom ? ('/club?id=' . (int)$userClubBottom['id']) : '/club';
?>

<?php if ($compactBottomMenu): ?>
  <div class="marea mt10">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="mbtn"><div class="mb_r"><div class="mb_c">
        <a href="/" class="mb_ttl home">Главная</a>
      </div></div></div>
      <div class="mbtn"><div class="mb_r"><div class="mb_c">
        <a href="/profile" class="mb_ttl pet">
          Питомец
          <?php if ($petPlusBadge): ?><img class="fr" src="/view/img/ico16-plus.png" width="16" height="16" alt="+"><?php endif; ?>
        </a>
      </div></div></div>
      <?php if ((int)$core->user['level'] >= 5): ?>
        <div class="mbtn"><div class="mb_r"><div class="mb_c">
          <a href="<?=$clubHref?>" class="mb_ttl club">
            Клуб
            <?php if ($clubPlusBadge): ?><img class="fr" src="/view/img/ico16-plus.png" width="16" height="16" alt="+"><?php endif; ?>
          </a>
        </div></div></div>
      <?php endif; ?>
    </div></div></div></div></div>
  </div>
<?php else: ?>
  <div class="marea mt5 dbmenu">
    <div class="bmenu bmenu_flex">
      <span class="wbmenu">
        <a href="/">
          <img src="/view/img/bmenu-home.png" width="75" height="67" alt="Главная">
          <span class="ttl-m green"><span class="tr"><span class="tc">Главная</span></span></span>
        </a>
      </span>
      <span class="wbmenu">
        <a href="/profile">
          <img src="/view/img/ava<?=$core->user['pet']?>.png" height="67" alt="Питомец">
          <?php if ($petPlusBadge): ?>
            <span class="plus"><img src="/view/img/ico16-plus.png" width="16" height="16" alt="+"></span>
          <?php endif; ?>
          <span class="ttl-m lyell"><span class="tr"><span class="tc">Питомец</span></span></span>
        </a>
      </span>
      <?php if ((int)$core->user['level'] >= 5): ?>
        <span class="wbmenu">
          <a href="<?=$clubHref?>">
            <img src="/view/img/bmenu-club.png" width="75" height="67" alt="Клуб">
            <?php if ($clubPlusBadge): ?>
              <span class="plus"><img src="/view/img/ico16-plus.png" width="16" height="16" alt="+"></span>
            <?php endif; ?>
            <span class="ttl-m lblue"><span class="tr"><span class="tc">Клуб</span></span></span>
          </a>
        </span>
      <?php endif; ?>
    </div>
  </div>
<?php endif; ?>

<div class="rplate mt10">
  <div class="rp_r">
    <div class="rp_c">
      <div class="wr">
        <div class="nav_bar_flex">
          <a href="/forum">Форум</a>
          <?php if ((int)$core->user['level'] >= 4): ?>
            <span class="nav_sep"></span>
            <a href="/chat">Чат</a>
          <?php endif; ?>
          <span class="nav_sep"></span>
          <a href="/threads?id=1">Новости</a>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="cntr mt5">
  <div class="hr2"></div>
  <?php $curEv = \core\Event::getCurrentEvent(); ?>
  <a href="/actions_list" class="ib tdn font_14">
    <div style="font-size: 15px; font-weight: bold; color: #D57120;" class="mb3 mt3">
      Марафон: «<?=htmlspecialchars($curEv['title'])?>»
    </div>
    <div class="green_dark mb3 font_12" style="font-weight: bold;">
      Награды и призы для каждого участника!
    </div>
  </a>
  <div class="hr2"></div>
</div>
