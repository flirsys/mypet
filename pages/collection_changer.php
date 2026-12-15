<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc">Обменник Коллекций</div></div></div>

<?php if (!empty($success)): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr succes font_14 p5">
      <?=htmlspecialchars($success)?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr warning font_14 p5">
      <?=htmlspecialchars($error)?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<div class="msg mrg_msg1 mt10 c_brown4">
	<div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="text_jewel">
      <span class="span1">
        <div class="cntr mt3 mb7 bold">Мое предложение</div>
        <span class="c_brown3 font_14">
          <div class="center">
            <?php if ($myOffer): ?>
              <?php
                $wDef = \core\Collection::$definitions[$myOffer['want_coll']];
                $gDef = \core\Collection::$definitions[$myOffer['give_coll']];
              ?>
              <div class="mb3">Хочу получить: <span class="bold green_dark"><?=$wDef['parts'][$myOffer['want_part']]?></span> (<?=$wDef['name']?>)</div>
              <div class="mb3 mt5">Отдам взамен: <span class="bold orange_dark2"><?=$gDef['parts'][$myOffer['give_part']]?></span> (<?=$gDef['name']?>)</div>
              <div class="mt10">
                <a href="/collection_changer?cancel=<?=$myOffer['id']?>" class="bbtn_red"><span class="br"><span class="bc">Отменить предложение</span></span></a>
              </div>
            <?php else: ?>
              <div class="mb3">Хочу получить (<a class="ib changer_link" href="/collection_changer_select?type=0">Выбрать</a>)</div>
              <?php if (!empty($wantCol) && !empty($wantPart)): ?>
                <span class="green_dark bold"><?=\core\Collection::$definitions[$wantCol]['parts'][$wantPart]?> (<?=\core\Collection::$definitions[$wantCol]['name']?>)</span>
              <?php else: ?>
                <span class="c_gray4"><span class="gray_color">Ничего не выбрано</span></span>
              <?php endif; ?><br>

              <div class="mb3 mt5">Отдам взамен (<a class="ib changer_link" href="/collection_changer_select?type=1">Выбрать</a>)</div>
              <?php if (!empty($giveCol) && !empty($givePart)): ?>
                <span class="orange_dark2 bold"><?=\core\Collection::$definitions[$giveCol]['parts'][$givePart]?> (<?=\core\Collection::$definitions[$giveCol]['name']?>)</span>
              <?php else: ?>
                <span class="c_gray4"><span class="gray_color">Ничего не выбрано</span></span>
              <?php endif; ?>

              <?php if (!empty($wantCol) && !empty($wantPart) && !empty($giveCol) && !empty($givePart)): ?>
                <form action="/collection_changer" method="POST" class="mt10">
                  <input type="hidden" name="create_offer" value="1">
                  <div class="bbtn_sm ib"><div class="br"><input type="submit" value="Разместить предложение"></div></div>
                </form>
              <?php endif; ?>
            <?php endif; ?>
          </div>
        </span>
      </span>
    </div>
	</div></div></div></div></div>
</div>

<div class="msg mrg_msg1 mt10 c_brown4">
	<div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="text_jewel">
      <span class="span1">
        <span class="font_14">
          <div class="cntr mt3 mb7 font_17 bold">Доступные предложения</div>
          <?php if (empty($otherOffers)): ?>
            <div class="c_gray cntr"><span class="gray_color">В клубе пока нет активных предложений обмена</span></div>
          <?php else: ?>
            <?php foreach ($otherOffers as $off): ?>
              <?php
                $wDef = \core\Collection::$definitions[$off['want_coll']];
                $gDef = \core\Collection::$definitions[$off['give_coll']];
                // Check if viewer has the wanted part
                $viewerHasPart = ($collModel->getCollection($myId, $off['want_coll'])['parts'][$off['want_part']]['count'] ?? 0) > 0;
              ?>
              <div class="pb5 pt5 mb5 font_14" style="border-bottom: 1px dotted #8b5a2b;">
                <a href="/view_profile?pet_id=<?=$off['user_id']?>" class="bold orange_dark2"><?=htmlspecialchars($off['user_name'])?></a>:<br>
                Хочет: <span class="green_dark bold"><?=$wDef['parts'][$off['want_part']]?></span><br>
                Отдает: <span class="orange_dark2 bold"><?=$gDef['parts'][$off['give_part']]?></span><br>
                <?php if ($viewerHasPart): ?>
                  <div class="mt5">
                    <a href="/collection_changer?accept=<?=$off['id']?>" class="bbtn"><span class="br"><span class="bc">Обменять (пошлина 10 <img src="/view/image/icons/coin.png" class="price_img" alt="">)</span></span></a>
                  </div>
                <?php else: ?>
                  <span class="c_gray font_12">У вас нет нужной части</span>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </span>
      </span>
    </div>
	</div></div></div></div></div>
</div>

<div class="msg mrg_msg1 mt10 c_brown3">
	<div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 left">
		<ul>
      <li>Можно обмениваться частями коллекций с другими игроками вашего клуба</li>
      <li>Обмен идет один к одному</li>
      <li>При обмене с каждого игрока взимается пошлина <img src="/view/image/icons/coin.png" class="price_img">10 монет</li>
    </ul>
  </div></div></div></div></div>
</div>

<div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
  <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/club" class="mb_ttl back">Назад в клуб</a></div></div></div>
</div></div></div></div></div>
