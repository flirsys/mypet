<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc"><span class="green_dark">Клуб <?=htmlspecialchars($club['name'])?></span></div></div></div>

<div class="msg mrg_msg1 mt10 mb10 c_brown4">
	<div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
		<img class="price_img" src="/view/image/icons/coin.png"> <a class="<?=$sort === 1 ? 'online_link1' : 'online_link0'?>" href="/club_budget_history_all?id=<?=$club['id']?>&amp;sort=1&amp;page=1">Монеты</a> <img src="/view/img/ico16-separator.png" class="mlr5" width="16" height="16" alt="|">
		<img class="price_img" src="/view/image/icons/heart.png"> <a class="<?=$sort === 2 ? 'online_link1' : 'online_link0'?>" href="/club_budget_history_all?id=<?=$club['id']?>&amp;sort=2&amp;page=1">Сердечки</a> <img src="/view/img/ico16-separator.png" class="mlr5" width="16" height="16" alt="|">
		<img class="price_img" src="/view/image/icons/expirience.png"> <a class="<?=$sort === 3 ? 'online_link1' : 'online_link0'?>" href="/club_budget_history_all?id=<?=$club['id']?>&amp;sort=3&amp;page=1">Опыт</a>
	</div></div></div></div></div>
</div>

<div class="msg mrg_msg1 mt5 c_brown4"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 left p10">
  <?php if (empty($rankings)): ?>
    <div class="cntr font_14 c_gray">Вкладов пока не было</div>
  <?php else: ?>
    <?php foreach ($rankings as $r): ?>
      <div class="td_un">
        <a href="/profile?id=<?=$r['user_id']?>" class=""><?=htmlspecialchars($r['name'])?></a>: <img class="price_img" src="/view/image/icons/<?=$currentIcon?>.png"><?=(int)$r['amount']?>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div></div></div></div></div></div>

<div class="msg mrg_msg1 mt5 c_brown4">
	<div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 left td_un">
		<div class="pl5">
      <span class="orange_dark2 mar3b">Мой вклад</span> <a href="/profile?id=<?=$myId?>" class=""><?=htmlspecialchars($core->user['name'])?></a>: <img class="price_img" src="/view/image/icons/<?=$currentIcon?>.png"><?=$myContribution?>
		</div>
	</div></div></div></div></div>
</div>

<?php if ($totalPages > 1): ?>
  <div class="msg mrg_msg1 mt5 c_brown4"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4"><div class="pgn">
    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
      <?php if ($p == $page_num): ?>
        <a class="page_link_current cur" href="/club_budget_history_all?id=<?=$club['id']?>&amp;sort=<?=$sort?>&amp;page=<?=$p?>"><?=$p?></a>
      <?php else: ?>
        <a class="page_link" href="/club_budget_history_all?id=<?=$club['id']?>&amp;sort=<?=$sort?>&amp;page=<?=$p?>"><?=$p?></a>
      <?php endif; ?>
    <?php endfor; ?>
    <?php if ($page_num < $totalPages): ?>
      <a class="page_link" href="/club_budget_history_all?id=<?=$club['id']?>&amp;sort=<?=$sort?>&amp;page=<?=$page_num + 1?>">&gt;&gt;</a>
    <?php endif; ?>
  </div></div></div></div></div></div></div>
<?php endif; ?>

<div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
	<div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/club_budget_history?id=<?=$club['id']?>" class="mb_ttl back">Назад в статистику</a></div></div></div>
</div></div></div></div></div></div>
