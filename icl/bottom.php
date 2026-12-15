<?php
  $gameSettings = $core->getAllG($core->user, 'settings') ?: [];
  $compactBottomMenu = !empty($gameSettings['bottom_list']);
  $clubGateLvl = \core\Core::getLevelGate('club');
  $userLvlBottom = (int)$core->user['level'];
  $userPetBottom = (int)($core->user['pet'] ?? 1);
  $clubPlusBadge = false;
  $userClubBottom = null;
  if ($userLvlBottom >= $clubGateLvl) {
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
  $clubHref = $userClubBottom ? ('/club?id=' . (int)$userClubBottom['id']) : '/club';
?>

<?php if ($compactBottomMenu): ?>
  <div class="marea mt10">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="mbtn"><div class="mb_r"><div class="mb_c">
        <a href="/" class="mb_ttl main"><span>Главная</span></a>
      </div></div></div>
      <div class="mbtn"><div class="mb_r"><div class="mb_c">
        <a href="/profile" class="mb_ttl no_icon">
          <img class="price_img" src="/view/img/ava<?=$userPetBottom?>_mini.png" width="20" height="20" alt="">
          <span>Питомец</span>
        </a>
      </div></div></div>
      <?php if ($userLvlBottom >= $clubGateLvl): ?>
        <div class="mbtn"><div class="mb_r"><div class="mb_c">
          <a href="<?=$clubHref?>" class="mb_ttl club">
            <span>Клуб</span>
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
          <img src="/view/img/ava<?=$userPetBottom?>.png" height="67" alt="Питомец">
          <span class="ttl-m lyell"><span class="tr"><span class="tc">Питомец</span></span></span>
        </a>
      </span>
      <?php if ($userLvlBottom >= $clubGateLvl): ?>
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
          <?php if ($userLvlBottom >= 4): ?>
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
    <div class="marathon_banner_title mb3 mt3">
      Марафон: «<?=\core\Security::escape($curEv['title'])?>»
    </div>
    <div class="green_dark mb3 font_12 marathon_banner_sub">
      Награды и призы для каждого участника!
    </div>
  </a>
  <div class="hr2"></div>
</div>
