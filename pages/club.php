<?php
  $clubFlashOk = $_SESSION['flash_ok'] ?? null;
  $clubFlashErr = $_SESSION['flash_err'] ?? null;
  unset($_SESSION['flash_ok'], $_SESSION['flash_err']);
  $noticeText = !empty($clubNotice) ? $clubNotice : $clubFlashOk;
  $clubGateLvl = \core\Core::getLevelGate('club');
?>
<?php if (!empty($club)): ?>

  <?php if ($core->isBanned()): ?>
    <?=$core->renderBanNotice()?>
  <?php endif; ?>

  <?php if (!empty($clubFlashErr)): ?>
    <div class="lplate warning mt10">
      <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4 font_14">
        <?=\core\Security::escape($clubFlashErr)?>
      </div></div></div>
    </div>
  <?php endif; ?>

  <?php if (!empty($noticeText)): ?>
    <div class="lplate succes mt10">
      <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4 font_14">
        <?=\core\Security::escape($noticeText)?>
      </div></div></div>
    </div>
  <?php endif; ?>

  <!-- CLUB TITLE -->
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="club_title cntr">
        <div class="font_15">
          <span class="green_dark">
            <?php if (!empty($club['gerb'])):
              $gerbSafe = max(1, min(10, (int)$club['gerb']));
            ?>
              <img class="price_img" src="/view/image/item/herb<?=$gerbSafe?>_mini.png" alt="">
            <?php endif; ?>
            Клуб <?=\core\Security::escape($club['name'])?><br>
            <span class="nowrap">
              <?php
                $stars = min(5, max(1, (int)floor($club['level'] / 10) + 1));
                for ($s = 1; $s <= 5; $s++) {
                  $starImg = ($s <= $stars) ? 'star2.png' : 'star1.png';
                  echo '<img class="price_img" src="/view/image/icons/' . $starImg . '" alt="">';
                }
              ?>
            </span>
          </span>
        </div>
      </div>
    </div></div></div></div></div>
  </div>

  <!-- CLUB ANNOUNCEMENT (MEMBERS ONLY) -->
  <?php if ($isMember && !empty($club['hint'])): ?>
    <div class="msg mrg_msg1 mt10 c_brown4">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p10 left font_14">
        <div class="bold green_dark mb3"><img class="price_img" src="/view/image/icons/chat.png" alt=""> Объявление:</div>
        <div class="orange_dark2"><?=nl2br(\core\Security::escape($club['hint']))?></div>
        <div class="small c_gray mt5"><?=date('j.n.Y H:i', (int)$club['hint_time'])?></div>
      </div></div></div></div></div>
    </div>
  <?php endif; ?>

  <!-- CLUB STATS (.prof_stats_list) -->
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="prof_stats_list">
        <div class="prof_stat_row">
          <span class="prof_stat_key">
            <img class="price_img" src="/view/image/icons/club_about.png" alt="">
            <span>О клубе</span>
          </span>
          <span class="prof_stat_val c_green" style="font-weight: normal;"><?=\core\Security::escape($club['about'] ?: 'Нет описания')?></span>
        </div>
        <div class="prof_stat_row">
          <span class="prof_stat_key">
            <img class="price_img" src="/view/image/icons/calendar.png" alt="">
            <span>Основан</span>
          </span>
          <span class="prof_stat_val c_green"><?=\core\Core::formatDateY((int)$club['created_at'], false, false)?></span>
        </div>
        <div class="prof_stat_row">
          <span class="prof_stat_key">
            <img class="price_img" src="/view/image/icons/level.png" alt="">
            <span>Уровень клуба</span>
          </span>
          <span class="prof_stat_val c_green"><?=(int)$club['level']?></span>
        </div>
        <div class="prof_stat_row">
          <span class="prof_stat_key">
            <img class="price_img" src="/view/image/icons/expirience.png" alt="">
            <span>Опыт клуба</span>
          </span>
          <span class="prof_stat_val c_green">
            <?=$core->formatNumber((int)$club['exp'])?> / <?=$core->formatNumber((int)$expNeeded)?> (<?=(int)$expPct?>%)
          </span>
        </div>
      </div>
      <div class="prg pdark blue mt3">
        <div class="end"><div class="rate" style="width:<?=min(100, max(0, (int)$expPct))?>%;"><div class="rr"><div class="rl"></div></div></div></div>
      </div>
    </div></div></div></div></div>
  </div>

  <!-- BUILDS PREVIEW -->
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <a class="orange_dark2 font_16 td_no dbl" href="/builds?id=<?=(int)$club['id']?>">
        <?php foreach ($builds as $b): ?>
          <img class="item_icon mb3" src="/view/image/item/<?=$b['img']?>" alt="">
        <?php endforeach; ?>
        <div class="font_15 mb3 mt5">Постройки: <?=(int)$totalBuildLvl?> уровень</div>
      </a>
    </div></div></div></div></div>
  </div>

  <!-- PUBLIC CLUB FORUM LINK -->
  <?php if (!$isMember): ?>
    <div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="mbtn"><div class="mb_r"><div class="mb_c">
        <a href="/forum?club_id=<?=(int)$club['id']?>" class="mb_ttl chat_read"><span>Форум клуба</span><span class="mbtn_meta">Общее</span></a>
      </div></div></div>
    </div></div></div></div></div></div>
  <?php endif; ?>

  <!-- CLUB PRIVATE MENU (MEMBERS ONLY) -->
  <?php if ($isMember): ?>
    <div class="marea mt10">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
        <div class="mbtn"><div class="mb_r"><div class="mb_c">
          <a href="/club_budget?id=<?=(int)$club['id']?>" class="mb_ttl budget">
            <span>Казна клуба</span>
            <span class="mbtn_meta">
              <img class="price_img" src="/view/image/icons/coin.png" alt=""><?=$core->formatNumber((int)$club['coin'])?>
              <img class="price_img" src="/view/image/icons/heart.png" alt=""><?=$core->formatNumber((int)$club['heart'])?>
            </span>
          </a>
        </div></div></div>
        <div class="mbtn"><div class="mb_r"><div class="mb_c">
          <a href="/forum?club_id=<?=(int)$club['id']?>" class="mb_ttl chat_read"><span>Форум клуба</span></a>
        </div></div></div>
        <div class="mbtn"><div class="mb_r"><div class="mb_c">
          <a href="/chat?id=<?=(int)$club['id']?>" class="mb_ttl chat_link">
            <span>Чат клуба</span>
            <?php if (!empty($hasUnreadClubChat)): ?>
              <span class="mbtn_meta ready">Новые <img src="/view/img/ico16-plus.png" width="16" height="16" alt="+"></span>
            <?php endif; ?>
          </a>
        </div></div></div>
        <div class="mbtn"><div class="mb_r"><div class="mb_c">
          <a href="/collection_changer?back=club" class="mb_ttl exchange"><span>Обмен коллекциями</span></a>
        </div></div></div>
        <?php if ($myRole >= \core\Club::ROLE_CURATOR): ?>
          <div class="mbtn"><div class="mb_r"><div class="mb_c">
            <a href="/reception?id=<?=(int)$club['id']?>" class="mb_ttl reception">
              <span>Набор в клуб</span>
              <?php if (!empty($pendingRequestsCount)): ?>
                <span class="mbtn_meta ready"><?=(int)$pendingRequestsCount?> <img src="/view/img/ico16-plus.png" width="16" height="16" alt="+"></span>
              <?php endif; ?>
            </a>
          </div></div></div>
        <?php endif; ?>
        <div class="mbtn"><div class="mb_r"><div class="mb_c">
          <a href="/club_history?id=<?=(int)$club['id']?>" class="mb_ttl history"><span>История клуба</span></a>
        </div></div></div>
        <div class="mbtn"><div class="mb_r"><div class="mb_c">
          <a href="/club_settings?id=<?=(int)$club['id']?>" class="mb_ttl settings"><span>Настройки клуба</span></a>
        </div></div></div>
      </div></div></div></div></div>
    </div>
  <?php endif; ?>

  <!-- MEMBERS LIST (compact single-row) -->
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="club_desc bold mb3 cntr">Состав клуба (<?=(int)$totalMembers?> из <?=(int)$maxMembers?>)</div>
      <div class="club_members_list">
        <?php $showActionCol = !$core->isBanned() && $isMember && $myRole >= \core\Club::ROLE_CURATOR; ?>
        <?php foreach ($members as $m): ?>
          <?php
            $mUid = (int)$m['user_id'];
            $mRole = (int)$m['role'];
            $roleClass = ($mRole >= \core\Club::ROLE_DEPUTY) ? 'c_green bold' : (($mRole === \core\Club::ROLE_CURATOR) ? 'c_green' : 'c_gray5');
            $roleLabel = \core\Club::$roleNames[$mRole] ?? 'Участник';
            $petAva = \core\Races::getSmallAvatar(isset($m['pet']) ? (int)$m['pet'] : 1);
            $lastOnline = (int)($m['online_time'] ?? 0);
            $isOnline = \core\Core::isUserOnline($m);
            $isInactive = $lastOnline > 0 && (time() - $lastOnline) > 7 * 86400;
            $canEditRole = $showActionCol && $mUid !== (int)$core->user['id'] && ($myRole > $mRole || $myRole === \core\Club::ROLE_DIRECTOR);
          ?>
          <div class="club_member_row">
            <div class="club_member_left">
              <?php if ($isInactive): ?>
                <img class="club_member_ava" src="/view/img/icons/excl.png" alt="Неактивен" title="Не заходил более 7 дней">
              <?php else: ?>
                <img class="club_member_ava" src="<?=$petAva?>" alt="">
              <?php endif; ?>
              <a href="/view_profile?pet_id=<?=$mUid?>" class="club_member_name"><?=\core\Security::escape($m['name'])?></a>
              <?php if ($isOnline): ?>
                <img class="club_member_online" src="/view/image/icons/online.png" alt="Онлайн">
              <?php endif; ?>
            </div>
            <div class="club_member_right">
              <span class="club_member_role <?=$roleClass?>"><?=$roleLabel?></span>
              <span class="club_member_exp" title="Вклад в опыт клуба">
                <img src="/view/image/icons/expirience.png" alt=""><?=$core->formatNumber((int)$m['exp_contributed'])?>
              </span>
              <?php if ($canEditRole): ?>
                <a href="/assign?pet_id=<?=$mUid?>" class="club_member_act">Звание</a>
              <?php elseif ($showActionCol): ?>
                <span class="club_member_act_spacer"></span>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <?=\core\Core::renderPagination($page_num, $maxPage, '/club?id=' . (int)$club['id'])?>
    </div></div></div></div></div>
  </div>

  <?php if (!$core->isBanned() && !$isMember && !$userClub && $hasInviteHere && (int)$core->user['level'] >= $clubGateLvl): ?>
    <div class="confirm_actions mt10">
      <form method="POST" action="/club" class="inline_form">
        <?=\core\Security::csrfField()?>
        <input type="hidden" name="accept_invite" value="<?=(int)$club['id']?>">
        <button type="submit" class="bbtn_submit compact">
          <span class="bbtn"><span class="br"><span class="bc plr5">Принять приглашение</span></span></span>
        </button>
      </form>
      <form method="POST" action="/club" class="inline_form">
        <?=\core\Security::csrfField()?>
        <input type="hidden" name="decline_invite" value="<?=(int)$club['id']?>">
        <button type="submit" class="bbtn_submit compact">
          <span class="bbtn_red"><span class="br"><span class="bc plr5">Отклонить</span></span></span>
        </button>
      </form>
    </div>
  <?php elseif (!$core->isBanned() && !$isMember && !$userClub && (int)$core->user['level'] >= $clubGateLvl && $totalMembers < $maxMembers): ?>
    <div class="cntr mt10">
      <form method="POST" action="/reception?id=<?=(int)$club['id']?>" class="inline_form">
        <?=\core\Security::csrfField()?>
        <input type="hidden" name="apply" value="1">
        <button type="submit" class="bbtn_submit compact">
          <span class="bbtn mt7 mb5"><span class="br"><span class="bc plr5">Подать заявку в клуб</span></span></span>
        </button>
      </form>
    </div>
  <?php endif; ?>

<?php else: ?>

  <!-- NOT IN A CLUB / ABOUT CLUBS VIEW -->
  <div class="ttl lgreen mrg_ttl mt10">
    <div class="tr">
      <div class="tc">О клубах</div>
    </div>
  </div>

  <?php if ($core->isBanned()): ?>
    <?=$core->renderBanNotice()?>
  <?php endif; ?>

  <?php if (!empty($clubFlashErr)): ?>
    <div class="lplate warning mt10">
      <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4"><?=\core\Security::escape($clubFlashErr)?></div></div></div>
    </div>
  <?php endif; ?>

  <?php if (!empty($noticeText)): ?>
    <div class="lplate succes mt10">
      <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4"><?=\core\Security::escape($noticeText)?></div></div></div>
    </div>
  <?php endif; ?>

  <?php if (!$core->isBanned() && !empty($pendingInvites)): ?>
    <div class="msg mrg_msg1 mt10 c_brown4">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p5">
        <div class="font_14 bold green_dark mb5 cntr">Вас пригласили в клуб!</div>
        <?php foreach ($pendingInvites as $idx => $inv): ?>
          <div class="ui_row pt3 pb3">
            <div class="ui_row_body">
              <div class="ui_row_title">
                <a href="/club?id=<?=(int)$inv['club_id']?>" class="orange_dark2"><?=\core\Security::escape($inv['club_name'])?></a>
                <span class="c_gray font_12">(ур. <?=(int)$inv['club_level']?>)</span>
              </div>
              <div class="ui_row_sub">Пригласил: <b><?=\core\Security::escape($inv['inviter_name'] ?: 'Руководство')?></b></div>
            </div>
            <div class="ui_row_act" style="flex-direction: row; gap: 5px;">
              <form method="POST" action="/club" class="inline_form">
                <?=\core\Security::csrfField()?>
                <input type="hidden" name="accept_invite" value="<?=(int)$inv['club_id']?>">
                <button type="submit" class="bbtn_submit compact">
                  <span class="bbtn"><span class="br"><span class="bc">Принять</span></span></span>
                </button>
              </form>
              <form method="POST" action="/club" class="inline_form">
                <?=\core\Security::csrfField()?>
                <input type="hidden" name="decline_invite" value="<?=(int)$inv['club_id']?>">
                <button type="submit" class="bbtn_submit compact">
                  <span class="bbtn_red"><span class="br"><span class="bc">Нет</span></span></span>
                </button>
              </form>
            </div>
          </div>
          <?php if ($idx < count($pendingInvites) - 1): ?><div class="hr4"></div><?php endif; ?>
        <?php endforeach; ?>
      </div></div></div></div></div>
    </div>
  <?php endif; ?>

  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p10">
      <span class="orange_dark2 font_14">
        Клуб &ndash; это объединение игроков с общими интересами! В клубе общаются, развивают постройки и помогают друг другу.
      </span>
      <div class="center mt10 mb10">
        <img src="/view/image/item/build1_2.png" alt="">
        <img src="/view/image/item/build2_2.png" alt="">
        <img src="/view/image/item/build3_2.png" alt="">
        <img src="/view/image/item/build4_2.png" alt="">
      </div>
      <div class="center">
        <span class="font_14">
          Все участники клубов получают дополнительные бонусы к
          <span><img class="price_img" src="/view/image/icons/expirience.png" alt="">опыту</span>,
          <span><img class="price_img" src="/view/image/icons/heart.png" alt="">сердечкам</span> и
          <span><img class="price_img" src="/view/image/icons/beauty.png" alt="">красоте.</span>
        </span>
      </div>
    </div></div></div></div></div>
  </div>

  <!-- POPULAR CLUBS (.ui_row) -->
  <?php if (!empty($popularClubs)): ?>
    <div class="msg mrg_msg1 mt10 c_brown4">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p10">
        <div class="font_15 bold mb10 cntr green_dark">Популярные клубы:</div>
        <?php foreach ($popularClubs as $idx => $pc): ?>
          <?php if ($idx > 0): ?><div class="hr mar4tb"></div><?php endif; ?>
          <div class="ui_row">
            <div class="ui_row_body">
              <div class="ui_row_title">
                <img class="price_img" src="/view/image/icons/club2.png" alt="">
                <a href="/club?id=<?=(int)$pc['id']?>" class="orange_dark2"><?=\core\Security::escape($pc['name'])?></a>
              </div>
              <div class="ui_row_sub">Уровень: <b><?=(int)$pc['level']?></b></div>
            </div>
            <?php if (!$core->isBanned()): ?>
              <div class="ui_row_act">
                <form method="POST" action="/reception?id=<?=(int)$pc['id']?>" class="inline_form">
                  <?=\core\Security::csrfField()?>
                  <input type="hidden" name="apply" value="1">
                  <button type="submit" class="btn_link_submit small c_green bold">Подать заявку</button>
                </form>
              </div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div></div></div></div></div>
    </div>
  <?php endif; ?>

  <!-- CREATE CLUB CALLOUT -->
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p10 cntr">
      <span class="orange_dark2 font_14">
        Либо создайте свой собственный клуб и станьте его Директором!
      </span>
      <br>
      <?php if (!$core->isBanned() && (int)$core->user['level'] >= 10): ?>
        <a href="/add_club" class="bbtn_red mt7 mb5">
          <span class="br"><span class="bc">Создать клуб</span></span>
        </a>
      <?php elseif ($core->isBanned()): ?>
        <span class="warning ib pt5">Создание клуба недоступно во время блокировки.</span>
      <?php else: ?>
        <span class="warning ib pt5">
          Создание доступно с <img src="/view/image/icons/up.png" alt="">10 уровня.
        </span>
      <?php endif; ?>
    </div></div></div></div></div>
  </div>

<?php endif; ?>
