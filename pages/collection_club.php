<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc">В клубе: <?=\core\Security::escape($partName)?></div></div></div>

<?php if (empty($members)): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr font_14 p10 c_gray">
      Ни у кого в клубе пока нет этой части (<?=\core\Security::escape($partName)?>)
    </div></div></div></div></div>
  </div>
<?php else: ?>
  <?php foreach ($members as $m):
    $isSelfMember = ((int)$m['user_id'] === (int)$core->user['id']);
  ?>
    <div class="msg mrg_msg1 mt5 c_brown4">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
        <div class="ui_row">
          <div class="ui_row_ico ico_plain">
            <span class="collection_part_slot">
              <span class="collection_item" style="background-image:url('<?=$partImg?>');"></span>
              <span class="collection_count"><?=(int)$m['count']?></span>
            </span>
          </div>
          <div class="ui_row_body">
            <div class="ui_row_title">
              <a class="orange_dark2" href="<?=$isSelfMember ? '/profile' : ('/view_profile?pet_id=' . (int)$m['user_id'])?>"><?=\core\Security::escape($m['name'])?></a>
              <?php if ($isSelfMember): ?><span class="lvl_badge green">Вы</span><?php endif; ?>
            </div>
            <div class="ui_row_sub">В наличии: <b><?=(int)$m['count']?></b> шт.</div>
          </div>
          <div class="ui_row_act">
            <?php if (!$isSelfMember): ?>
              <a href="/send?id=<?=(int)$m['user_id']?>" class="bbtn"><span class="br"><span class="bc">Написать</span></span></a>
            <?php else: ?>
              <span class="c_gray font_12">Ваши части</span>
            <?php endif; ?>
          </div>
        </div>
      </div></div></div></div></div>
    </div>
  <?php endforeach; ?>
<?php endif; ?>

<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/collection?id=<?=(int)$colId?>" class="mb_ttl back"><span>Назад в коллекцию</span></a></div></div></div>
  </div></div></div></div></div>
</div>
