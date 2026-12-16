<?php
  $cbhFlashOk = $_SESSION['flash_ok'] ?? null;
  $cbhFlashErr = $_SESSION['flash_err'] ?? null;
  unset($_SESSION['flash_ok'], $_SESSION['flash_err']);
  $clubId = (int)$club['id'];
  $askReset = isset($_GET['reset']) || isset($_GET['ask_reset']);
  $pgBase = '/club_budget_history?id=' . $clubId . '&sort=' . (int)$sort . ($isAll ? '&all=1' : '');
?>
<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc"><span class="green_dark">Клуб <?=\core\Security::escape($club['name'])?></span></div></div></div>

<?php if (!empty($cbhFlashErr)): ?>
  <div class="lplate warning mt10"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4"><?=\core\Security::escape($cbhFlashErr)?></div></div></div></div>
<?php endif; ?>
<?php if (!empty($cbhFlashOk)): ?>
  <div class="lplate succes mt10"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4"><?=\core\Security::escape($cbhFlashOk)?></div></div></div></div>
<?php endif; ?>

<!-- TIME FILTER TOGGLE -->
<div class="msg mrg_msg1 mt10 mb5 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr font_13">
    <div class="tab_bar">
      <a class="<?=!$isAll ? 'online_link1' : 'online_link0'?>" href="/club_budget_history?id=<?=$clubId?>&amp;sort=<?=(int)$sort?>">За текущий период</a>
      <img src="/view/img/ico16-separator.png" width="16" height="16" alt="|">
      <a class="<?=$isAll ? 'online_link1' : 'online_link0'?>" href="/club_budget_history?id=<?=$clubId?>&amp;sort=<?=(int)$sort?>&amp;all=1">За всё время</a>
    </div>
  </div></div></div></div></div>
</div>

<!-- CURRENCY FILTER TOGGLE -->
<div class="msg mrg_msg1 mt5 mb10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr">
    <div class="tab_bar">
      <a class="<?=$sort === 1 ? 'online_link1' : 'online_link0'?>" href="/club_budget_history?id=<?=$clubId?>&amp;sort=1&amp;page=1<?=$isAll ? '&amp;all=1' : ''?>"><img class="price_img" src="/view/image/icons/coin.png" alt="">Монеты</a>
      <img src="/view/img/ico16-separator.png" width="16" height="16" alt="|">
      <a class="<?=$sort === 2 ? 'online_link1' : 'online_link0'?>" href="/club_budget_history?id=<?=$clubId?>&amp;sort=2&amp;page=1<?=$isAll ? '&amp;all=1' : ''?>"><img class="price_img" src="/view/image/icons/heart.png" alt="">Сердечки</a>
      <img src="/view/img/ico16-separator.png" width="16" height="16" alt="|">
      <a class="<?=$sort === 3 ? 'online_link1' : 'online_link0'?>" href="/club_budget_history?id=<?=$clubId?>&amp;sort=3&amp;page=1<?=$isAll ? '&amp;all=1' : ''?>"><img class="price_img" src="/view/image/icons/expirience.png" alt="">Опыт</a>
    </div>
  </div></div></div></div></div>
</div>

<div class="msg mrg_msg1 mt5 c_brown4"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 left">
  <?php if (empty($rankings)): ?>
    <div class="cntr font_14 c_gray p5">Вкладов пока не было</div>
  <?php else: ?>
    <div class="club_members_list">
      <?php foreach ($rankings as $r):
        $rAva = \core\Races::getSmallAvatar(isset($r['pet']) ? (int)$r['pet'] : 1);
      ?>
        <div class="club_member_row">
          <div class="club_member_left">
            <img class="club_member_ava" src="<?=$rAva?>" alt="">
            <a href="/view_profile?pet_id=<?=(int)$r['user_id']?>" class="club_member_name"><?=\core\Security::escape($r['name'])?></a>
          </div>
          <div class="club_member_right">
            <span class="club_member_exp">
              <img src="/view/image/icons/<?=$currentIcon?>.png" alt=""><?=$core->formatNumber((int)$r['amount'])?>
            </span>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div></div></div></div></div></div>

<div class="msg mrg_msg1 mt5 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="prof_stats_list">
      <div class="prof_stat_row">
        <span class="prof_stat_key">Мой вклад (<?=$isAll ? 'за всё время' : 'за период'?>)</span>
        <span class="prof_stat_val">
          <img class="price_img" src="/view/image/icons/<?=$currentIcon?>.png" alt=""><?=$core->formatNumber((int)$myContribution)?>
        </span>
      </div>
      <?php if (!$isAll): ?>
        <div class="prof_stat_row">
          <span class="prof_stat_key">Последнее обнуление</span>
          <span class="prof_stat_val" style="font-weight: normal;">
            <?=\core\Security::escape($lastResetDate)?>
            <?php if ($resetUserName): ?>
              (<a href="/view_profile?pet_id=<?=(int)$club['last_reset_user']?>"><?=\core\Security::escape($resetUserName)?></a>)
            <?php endif; ?>
          </span>
        </div>
      <?php endif; ?>
    </div>
  </div></div></div></div></div>
</div>

<?php if ($totalPages > 1): ?>
  <div class="msg mrg_msg1 mt5 c_brown4"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <?=\core\Core::renderPagination($page_num, $totalPages, $pgBase)?>
  </div></div></div></div></div></div>
<?php endif; ?>

<?php if (!$isAll): ?>

  <?php if ($isDirector): ?>
    <?php if ($askReset): ?>
      <div class="lplate mt10">
        <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
          <div class="orange_dark2 bold mb5">Обнулить текущую статистику вкладов за период?</div>
          <div class="confirm_actions">
            <form method="POST" action="/club_budget_history?id=<?=$clubId?>" class="inline_form">
              <?=\core\Security::csrfField()?>
              <input type="hidden" name="confirm_reset" value="1">
              <button type="submit" class="bbtn_submit compact">
                <span class="bbtn_red"><span class="br"><span class="bc plr5">Да, обнулить</span></span></span>
              </button>
            </form>
            <a href="/club_budget_history?id=<?=$clubId?>" class="bbtn"><span class="br"><span class="bc plr5">Отмена</span></span></a>
          </div>
        </div></div></div>
      </div>
    <?php else: ?>
      <div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
        <div class="mbtn"><div class="mb_r"><div class="mb_c">
          <a href="/club_budget_history?id=<?=$clubId?>&amp;reset=1" class="mb_ttl error"><span>Обнулить статистику за период</span></a>
        </div></div></div>
      </div></div></div></div></div></div>
    <?php endif; ?>
  <?php endif; ?>
<?php endif; ?>

<div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
  <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/club_budget?id=<?=$clubId?>" class="mb_ttl back"><span>Назад в казну</span></a></div></div></div>
</div></div></div></div></div></div>
