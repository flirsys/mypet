<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc"><span class="green_dark">Клуб <?=htmlspecialchars($club['name'])?></span></div></div></div>

<!-- TIME FILTER TOGGLE -->
<div class="msg mrg_msg1 mt10 mb5 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr font_13">
    <?php if (!$isAll): ?>
      <span class="bold c_green">[За текущий период]</span>
      <span class="c_gray font_12"> | </span>
      <a href="/club_budget_history?id=<?=$club['id']?>&amp;sort=<?=$sort?>&amp;all=1" class="c_brown3">За всё время</a>
    <?php else: ?>
      <a href="/club_budget_history?id=<?=$club['id']?>&amp;sort=<?=$sort?>" class="c_brown3">За текущий период</a>
      <span class="c_gray font_12"> | </span>
      <span class="bold c_green">[За всё время]</span>
    <?php endif; ?>
  </div></div></div></div></div>
</div>

<!-- CURRENCY FILTER TOGGLE -->
<div class="msg mrg_msg1 mt5 mb10 c_brown4">
	<div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr">
		<img class="price_img" src="/view/image/icons/coin.png"><a class="<?=$sort === 1 ? 'online_link1' : 'online_link0'?>" href="/club_budget_history?id=<?=$club['id']?>&amp;sort=1&amp;page=1<?=$isAll ? '&amp;all=1' : ''?>">Монеты</a> <img src="/view/img/ico16-separator.png" class="mlr5" width="16" height="16" alt="|">
		<img class="price_img" src="/view/image/icons/heart.png"><a class="<?=$sort === 2 ? 'online_link1' : 'online_link0'?>" href="/club_budget_history?id=<?=$club['id']?>&amp;sort=2&amp;page=1<?=$isAll ? '&amp;all=1' : ''?>">Сердечки</a> <img src="/view/img/ico16-separator.png" class="mlr5" width="16" height="16" alt="|">
		<img class="price_img" src="/view/image/icons/expirience.png"><a class="<?=$sort === 3 ? 'online_link1' : 'online_link0'?>" href="/club_budget_history?id=<?=$club['id']?>&amp;sort=3&amp;page=1<?=$isAll ? '&amp;all=1' : ''?>">Опыт</a>
	</div></div></div></div></div>
</div>

<div class="msg mrg_msg1 mt5 c_brown4"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 left p10">
  <?php if (empty($rankings)): ?>
    <div class="cntr font_14 c_gray">Вкладов пока не было</div>
  <?php else: ?>
    <?php foreach ($rankings as $r): ?>
      <div class="td_un font_14 pt3 pb3">
        <a href="/profile?id=<?=$r['user_id']?>" class="bold c_brown3"><?=htmlspecialchars($r['name'])?></a>: 
        <img class="price_img" src="/view/image/icons/<?=$currentIcon?>.png"> <b><?=(int)$r['amount']?></b>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div></div></div></div></div></div>

<div class="msg mrg_msg1 mt5 c_brown4">
	<div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 left font_14">
		<div class="pl5 td_un">
			<span class="orange_dark2 mar3b">Мой вклад (<?=$isAll ? 'за всё время' : 'за период'?>)</span>: <img class="price_img" src="/view/image/icons/<?=$currentIcon?>.png"> <b><?=$myContribution?></b>
    </div>
	</div></div></div></div></div>
</div>

<?php if ($totalPages > 1): ?>
  <div class="msg mrg_msg1 mt5 c_brown4"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4"><div class="pgn">
    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
      <?php if ($p == $page_num): ?>
        <a class="page_link_current cur" href="/club_budget_history?id=<?=$club['id']?>&amp;sort=<?=$sort?>&amp;page=<?=$p?><?=$isAll ? '&amp;all=1' : ''?>"><?=$p?></a>
      <?php else: ?>
        <a class="page_link" href="/club_budget_history?id=<?=$club['id']?>&amp;sort=<?=$sort?>&amp;page=<?=$p?><?=$isAll ? '&amp;all=1' : ''?>"><?=$p?></a>
      <?php endif; ?>
    <?php endfor; ?>
    <?php if ($page_num < $totalPages): ?>
      <a class="page_link" href="/club_budget_history?id=<?=$club['id']?>&amp;sort=<?=$sort?>&amp;page=<?=$page_num + 1?><?=$isAll ? '&amp;all=1' : ''?>">&gt;&gt;</a>
    <?php endif; ?>
  </div></div></div></div></div></div></div>
<?php endif; ?>

<?php if (!$isAll): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 td_un font_13">
      Последнее обнуление: <?=$lastResetDate?>
      <?php if ($resetUserName): ?>
        (<a class="club_member" href="/profile?id=<?=$club['last_reset_user']?>"><?=htmlspecialchars($resetUserName)?></a>)
      <?php endif; ?>
    </div></div></div></div></div>
  </div>

  <?php if ($isDirector): ?>
    <?php if (isset($_GET['ask_reset'])): ?>
      <div class="lplate mt10">
        <div class="wr_c1"><div class="wr_c2"><div class="wr_c3">
          <div class="mb5">Обнулить текущую статистику вкладов за период?</div>
          <a href="/club_budget_history?id=<?=(int)$club['id']?>&amp;confirm=1" class="bbtn_red"><span class="br"><span class="bc">Да, обнулить</span></span></a>
          <a href="/club_budget_history?id=<?=(int)$club['id']?>" class="bbtn ml5"><span class="br"><span class="bc">Отмена</span></span></a>
        </div></div></div>
      </div>
    <?php else: ?>
      <div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
        <div class="mbtn"><div class="mb_r"><div class="mb_c">
          <a href="/club_budget_history?id=<?=(int)$club['id']?>&amp;ask_reset=1" class="mb_ttl error">Обнулить статистику за период</a>
        </div></div></div>
      </div></div></div></div></div></div>
    <?php endif; ?>
  <?php endif; ?>
<?php endif; ?>

<div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
	<div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/club_budget?id=<?=$club['id']?>" class="mb_ttl back">Назад в казну</a></div></div></div>
</div></div></div></div></div></div>
