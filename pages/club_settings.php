<?php
  $csFlashOk = $_SESSION['flash_ok'] ?? null;
  $csFlashErr = $_SESSION['flash_err'] ?? null;
  unset($_SESSION['flash_ok'], $_SESSION['flash_err']);
  $errText = !empty($error) ? $error : $csFlashErr;
  $okText = !empty($success) ? $success : $csFlashOk;
  $clubId = (int)$club['id'];
  $myRole = (int)$member['role'];
  $isBannedCs = $core->isBanned();
  $confirmGerbId = ($tab === 'gerb' && isset($_GET['confirm_gerb'])) ? max(1, min(10, (int)$_GET['confirm_gerb'])) : 0;
  $canLeaveClub = !($myRole === \core\Club::ROLE_DIRECTOR && (int)($club['members_count'] ?? 1) > 1);
?>
<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr"><div class="tc"><?=$myRole >= \core\Club::ROLE_CURATOR ? 'Управление клубом' : 'Настройки клуба'?>: <?=\core\Security::escape($club['name'])?></div></div>
</div>

<?php if ($myRole >= \core\Club::ROLE_CURATOR): ?>
  <div class="msg mrg_msg1 mt10 mb5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr">
      <div class="tab_bar compact_tabs">
        <a href="/club_settings?id=<?=$clubId?>&amp;tab=main" class="<?=$tab === 'main' ? 'online_link1' : 'online_link0'?>">Общие</a>
        <a href="/club_settings?id=<?=$clubId?>&amp;tab=members" class="<?=$tab === 'members' ? 'online_link1' : 'online_link0'?>">Участники</a>
        <a href="/club_settings?id=<?=$clubId?>&amp;tab=hint" class="<?=$tab === 'hint' ? 'online_link1' : 'online_link0'?>">Объявление</a>
        <?php if ($myRole >= \core\Club::ROLE_DEPUTY): ?>
          <a href="/club_settings?id=<?=$clubId?>&amp;tab=about" class="<?=$tab === 'about' ? 'online_link1' : 'online_link0'?>">О клубе</a>
          <a href="/club_settings?id=<?=$clubId?>&amp;tab=gerb" class="<?=$tab === 'gerb' ? 'online_link1' : 'online_link0'?>">Герб</a>
        <?php endif; ?>
        <?php if ($myRole >= \core\Club::ROLE_DIRECTOR): ?>
          <a href="/club_settings?id=<?=$clubId?>&amp;tab=rename" class="<?=$tab === 'rename' ? 'online_link1' : 'online_link0'?>">Имя</a>
        <?php endif; ?>
      </div>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<!-- NOTICES -->
<?php if (!empty($errText)): ?>
  <div class="lplate warning mt5">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4 font_14">
      <?=\core\Security::escape($errText)?>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($okText)): ?>
  <div class="lplate succes mt5">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4 font_14">
      <?=\core\Security::escape($okText)?>
    </div></div></div>
  </div>
<?php endif; ?>

<!-- TAB CONTENT: MAIN -->
<?php if ($tab === 'main'): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_14">
      <div class="cntr mb10">
        <?php if (!empty($club['gerb'])): ?>
          <img class="item_icon" src="/view/image/item/herb<?=(int)$club['gerb']?>.png" alt="Герб"><br>
        <?php endif; ?>
        <span class="bold c_brown3 font_16"><?=\core\Security::escape($club['name'])?></span><br>
        <div class="font_12 c_brown3 mt3">
          <span class="stat_pair">
            <span class="stat_pair_item"><img class="price_img" src="/view/image/icons/level.png" alt="">Уровень: <b><?=(int)$club['level']?></b></span>
            <span class="stat_pair_item"><img class="price_img" src="/view/image/icons/club2.png" alt="">Участников: <b><?=(int)$club['members_count']?></b></span>
          </span>
        </div>
      </div>

      <div class="prof_stats_list">
        <div class="prof_stat_row">
          <span class="prof_stat_key">Ваша должность</span>
          <span class="prof_stat_val"><?=\core\Security::escape($member['role_name'] ?? 'Участник')?></span>
        </div>
        <?php if (!empty($roleDesc)): ?>
          <div class="prof_stat_row">
            <span class="prof_stat_key">Права</span>
            <span class="prof_stat_val" style="font-weight: normal;"><?=\core\Security::escape($roleDesc)?></span>
          </div>
        <?php endif; ?>
        <div class="prof_stat_row">
          <span class="prof_stat_key">В казне</span>
          <span class="prof_stat_val">
            <span class="stat_pair">
              <span class="stat_pair_item"><img class="price_img" src="/view/image/icons/coin.png" alt=""><?=$core->formatNumber((int)$club['coin'])?></span>
              <span class="stat_pair_item"><img class="price_img" src="/view/image/icons/heart.png" alt=""><?=$core->formatNumber((int)$club['heart'])?></span>
            </span>
          </span>
        </div>
      </div>
    </div></div></div></div></div>
  </div>

  <div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/club_budget_history?id=<?=$clubId?>" class="mb_ttl budget"><span>Казна и вклады</span></a></div></div></div>
    <?php if ($myRole >= \core\Club::ROLE_CURATOR): ?>
      <div class="mbtn"><div class="mb_r"><div class="mb_c">
        <a href="/reception?id=<?=$clubId?>" class="mb_ttl reception">
          <span>Набор в клуб</span>
          <?php if (!empty($pendingRequestsCount)): ?>
            <span class="mbtn_meta ready"><?=(int)$pendingRequestsCount?> <img src="/view/img/ico16-plus.png" width="16" height="16" alt="+"></span>
          <?php endif; ?>
        </a>
      </div></div></div>
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/club_settings?id=<?=$clubId?>&amp;tab=members" class="mb_ttl edit"><span>Управление участниками</span></a></div></div></div>
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/club_settings?id=<?=$clubId?>&amp;tab=hint" class="mb_ttl hint"><span>Объявление клуба</span></a></div></div></div>
    <?php endif; ?>
    <?php if ($myRole >= \core\Club::ROLE_DEPUTY): ?>
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/club_settings?id=<?=$clubId?>&amp;tab=about" class="mb_ttl edit"><span>Описание и девиз клуба</span></a></div></div></div>
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/club_settings?id=<?=$clubId?>&amp;tab=gerb" class="mb_ttl best"><span>Герб клуба</span></a></div></div></div>
    <?php endif; ?>
    <?php if ($myRole >= \core\Club::ROLE_DIRECTOR): ?>
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/club_settings?id=<?=$clubId?>&amp;tab=rename" class="mb_ttl settings"><span>Переименовать клуб</span></a></div></div></div>
    <?php endif; ?>
    <?php if (!empty($canClaimLead)): ?>
      <form method="POST" action="/club_settings?id=<?=$clubId?>" class="block_form">
        <?=\core\Security::csrfField()?>
        <input type="hidden" name="claim_leader" value="1">
        <div class="mbtn"><div class="mb_r"><div class="mb_c">
          <button type="submit" class="mbtn_submit"><span class="mb_ttl best"><span>Принять руководство клубом</span></span></button>
        </div></div></div>
      </form>
    <?php endif; ?>
    <?php if ($canLeaveClub): ?>
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/leave_club?id=<?=$clubId?>" class="mb_ttl error"><span>Покинуть клуб</span></a></div></div></div>
    <?php endif; ?>
  </div></div></div></div></div></div>

  <?php if (!$canLeaveClub): ?>
    <div class="msg mrg_msg1 mt5 c_brown4">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr font_12 c_gray">
        Чтобы покинуть клуб, сначала передайте звание Директора другому участнику в разделе «Участники».
      </div></div></div></div></div>
    </div>
  <?php endif; ?>

<!-- TAB CONTENT: MEMBERS -->
<?php elseif ($tab === 'members' && $myRole >= \core\Club::ROLE_CURATOR): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="bold mb3 cntr">Управление участниками</div>
      <div class="club_members_list">
        <?php
          $manageableCount = 0;
          foreach (($clubMembers ?? []) as $cm):
            $cmUid = (int)$cm['user_id'];
            if ($cmUid === (int)$core->user['id']) continue;
            $cmRole = (int)$cm['role'];
            $canManage = ($myRole > $cmRole || $myRole === \core\Club::ROLE_DIRECTOR);
            $petAva = \core\Races::getSmallAvatar(isset($cm['pet']) ? (int)$cm['pet'] : 1);
            $roleName = \core\Club::$roleNames[$cmRole] ?? 'Участник';
            $roleClass = ($cmRole >= \core\Club::ROLE_DEPUTY) ? 'c_green bold' : (($cmRole === \core\Club::ROLE_CURATOR) ? 'c_green' : 'c_gray5');
            $manageableCount++;
        ?>
          <div class="club_member_row">
            <div class="club_member_left">
              <img class="club_member_ava" src="<?=$petAva?>" alt="">
              <a href="/view_profile?pet_id=<?=$cmUid?>" class="club_member_name"><?=\core\Security::escape($cm['name'])?></a>
            </div>
            <div class="club_member_right">
              <span class="club_member_role <?=$roleClass?>"><?=$roleName?></span>
              <?php if ($canManage): ?>
                <a href="/assign?pet_id=<?=$cmUid?>" class="club_member_act">Звание</a>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <?php if ($manageableCount === 0): ?>
        <div class="marea_empty">Других участников в клубе пока нет.</div>
      <?php endif; ?>
    </div></div></div></div></div>
  </div>

<!-- TAB CONTENT: ABOUT -->
<?php elseif ($tab === 'about'): ?>
  <?php if ($isBannedCs): ?>
    <?=$core->renderBanNotice()?>
  <?php else: ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_14">
      <form action="/club_settings?id=<?=$clubId?>&amp;tab=about" method="POST">
        <?=\core\Security::csrfField()?>
        <input type="hidden" name="action" value="about">
        <b>Информация и девиз клуба:</b><br>
        <textarea name="about" rows="3" maxlength="100" class="thread_text"><?=\core\Security::escape($club['about'] ?? '')?></textarea><br>
        <span class="gray_color font_12">Не более 100 символов</span><br>
        <div class="mt5">
          <button type="submit" class="bbtn_submit compact">
            <span class="bbtn"><span class="br"><span class="bc plr5">Сохранить</span></span></span>
          </button>
        </div>
      </form>
    </div></div></div></div></div>
  </div>
  <?php endif; ?>

<!-- TAB CONTENT: GERB -->
<?php elseif ($tab === 'gerb'): ?>
  <?php if ($confirmGerbId > 0): ?>
    <div class="lplate mt10">
      <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
        <div class="mb5">
          <img src="/view/image/item/herb<?=$confirmGerbId?>.png" alt="Герб"><br>
          <span class="orange_dark2 bold">Установить этот герб за <img src="/view/image/icons/coin.png" class="price_img" alt="">10 000 монет из казны клуба?</span>
        </div>
        <div class="confirm_actions">
          <form method="POST" action="/club_settings?id=<?=$clubId?>&amp;tab=gerb" class="inline_form">
            <?=\core\Security::csrfField()?>
            <input type="hidden" name="buy_gerb" value="<?=$confirmGerbId?>">
            <button type="submit" class="bbtn_submit compact">
              <span class="bbtn"><span class="br"><span class="bc plr5">Купить за 10 000</span></span></span>
            </button>
          </form>
          <a href="/club_settings?id=<?=$clubId?>&amp;tab=gerb" class="bbtn_red"><span class="br"><span class="bc plr5">Отмена</span></span></a>
        </div>
      </div></div></div>
    </div>
  <?php endif; ?>

  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr">
      <div class="mb5 font_14 bold">Выберите герб для клуба:</div>
      <?php for ($i = 1; $i <= 5; $i++): ?>
        <a class="tdn" href="/club_settings?id=<?=$clubId?>&amp;tab=gerb&amp;confirm_gerb=<?=$i?>">
          <img class="m3" style="<?=(int)($club['gerb'] ?? 0) === $i ? 'border: 2px solid #558b2f; border-radius: 4px;' : ''?>" src="/view/image/item/herb<?=$i?>.png" alt="Герб <?=$i?>">
        </a>
      <?php endfor; ?>
      <br>
      <?php for ($i = 6; $i <= 10; $i++): ?>
        <a class="tdn" href="/club_settings?id=<?=$clubId?>&amp;tab=gerb&amp;confirm_gerb=<?=$i?>">
          <img class="m3" style="<?=(int)($club['gerb'] ?? 0) === $i ? 'border: 2px solid #558b2f; border-radius: 4px;' : ''?>" src="/view/image/item/herb<?=$i?>.png" alt="Герб <?=$i?>">
        </a>
      <?php endfor; ?>
    </div></div></div></div></div>
  </div>

  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_13">
      Цена любого герба: <img src="/view/image/icons/coin.png" class="price_img" alt=""> 10 000 монет из казны клуба
    </div></div></div></div></div>
  </div>

<!-- TAB CONTENT: HINT -->
<?php elseif ($tab === 'hint'): ?>
  <?php if ($isBannedCs): ?>
    <?=$core->renderBanNotice()?>
  <?php else: ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_14">
      <form action="/club_settings?id=<?=$clubId?>&amp;tab=hint" method="POST">
        <?=\core\Security::csrfField()?>
        <input type="hidden" name="action" value="hint">
        <span class="orange_dark2 bold">Текст клубного объявления дня:</span><br>
        <textarea name="text" class="thread_text" rows="4"><?=\core\Security::escape($club['hint'] ?? '')?></textarea><br>
        <div class="mt5">
          <button type="submit" class="bbtn_submit compact">
            <span class="bbtn"><span class="br"><span class="bc plr5">Опубликовать</span></span></span>
          </button>
        </div>
      </form>
    </div></div></div></div></div>
  </div>
  <?php endif; ?>

<!-- TAB CONTENT: RENAME -->
<?php elseif ($tab === 'rename'): ?>
  <?php if ($isBannedCs): ?>
    <?=$core->renderBanNotice()?>
  <?php else: ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_14">
      <form action="/club_settings?id=<?=$clubId?>&amp;tab=rename" method="POST">
        <?=\core\Security::csrfField()?>
        <input type="hidden" name="action" value="rename">
        <b>Новое имя клуба:</b><br>
        <input type="text" class="login_input mt3" name="name" maxlength="24" value="<?=\core\Security::escape($club['name'])?>"><br>
        <div class="mt5">
          <button type="submit" class="bbtn_submit compact">
            <span class="bbtn"><span class="br"><span class="bc plr5">Переименовать</span></span></span>
          </button>
        </div>
        <div class="orange_dark2 font_13 mt5">Стоимость: <img class="price_img" src="/view/image/icons/coin.png" alt=""> 1 000 личных монет</div>
      </form>
    </div></div></div></div></div>
  </div>
  <?php endif; ?>
<?php endif; ?>

<!-- COMMON BACK BUTTON -->
<div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
  <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/club?id=<?=$clubId?>" class="mb_ttl back"><span>Назад в клуб</span></a></div></div></div>
</div></div></div></div></div></div>
