<?php
  $ccFlashOk = $_SESSION['flash_ok'] ?? null;
  $ccFlashErr = $_SESSION['flash_err'] ?? null;
  unset($_SESSION['flash_ok'], $_SESSION['flash_err']);
  $okMsg = !empty($success) ? $success : $ccFlashOk;
  $errMsg = !empty($error) ? $error : $ccFlashErr;
  $fromClub = (($_GET['back'] ?? '') === 'club');
  $backHref = $fromClub ? '/club' : '/collections';
  $backLabel = $fromClub ? 'Назад в клуб' : 'Назад в коллекции';
?>
<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc">Обменник коллекций</div></div></div>

<?php if (!empty($okMsg)): ?>
  <div class="lplate succes mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4 font_14">
      <?=\core\Security::escape($okMsg)?>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($errMsg)): ?>
  <div class="lplate warning mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4 font_14">
      <?=\core\Security::escape($errMsg)?>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if ($core->isBanned()): ?>
  <?=$core->renderBanNotice()?>
<?php else: ?>
<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr font_14">
    <div class="mt3 mb7 bold font_15">Моё предложение</div>
    <?php if ($myOffer): ?>
      <?php
        $wDef = \core\Collection::$definitions[$myOffer['want_coll']];
        $gDef = \core\Collection::$definitions[$myOffer['give_coll']];
      ?>
      <div class="mb3">Хочу получить: <span class="bold green_dark"><?=\core\Security::escape($wDef['parts'][$myOffer['want_part']])?></span> (<?=\core\Security::escape($wDef['name'])?>)</div>
      <div class="mb3 mt5">Отдам взамен: <span class="bold orange_dark2"><?=\core\Security::escape($gDef['parts'][$myOffer['give_part']])?></span> (<?=\core\Security::escape($gDef['name'])?>)</div>
      <div class="mt10">
        <form method="POST" action="/collection_changer<?=$fromClub ? '?back=club' : ''?>" class="inline_form">
          <?=\core\Security::csrfField()?>
          <input type="hidden" name="cancel_trade" value="<?=(int)$myOffer['id']?>">
          <button type="submit" class="bbtn_submit compact">
            <span class="bbtn_red"><span class="br"><span class="bc plr5">Отменить предложение</span></span></span>
          </button>
        </form>
      </div>
    <?php else: ?>
      <div class="ui_row">
        <div class="ui_row_body">
          <div class="ui_row_title">Хочу получить</div>
          <div class="ui_row_sub">
            <?php if (!empty($wantCol) && !empty($wantPart)): ?>
              <span class="green_dark bold"><?=\core\Security::escape(\core\Collection::$definitions[$wantCol]['parts'][$wantPart])?></span> (<?=\core\Security::escape(\core\Collection::$definitions[$wantCol]['name'])?>)
            <?php else: ?>
              <span class="c_gray">Ничего не выбрано</span>
            <?php endif; ?>
          </div>
        </div>
        <div class="ui_row_act">
          <a class="bbtn" href="/collection_changer_select?type=0"><span class="br"><span class="bc">Выбрать</span></span></a>
        </div>
      </div>
      <div class="hr4"></div>
      <div class="ui_row">
        <div class="ui_row_body">
          <div class="ui_row_title">Отдам взамен</div>
          <div class="ui_row_sub">
            <?php if (!empty($giveCol) && !empty($givePart)): ?>
              <span class="orange_dark2 bold"><?=\core\Security::escape(\core\Collection::$definitions[$giveCol]['parts'][$givePart])?></span> (<?=\core\Security::escape(\core\Collection::$definitions[$giveCol]['name'])?>)
            <?php else: ?>
              <span class="c_gray">Ничего не выбрано</span>
            <?php endif; ?>
          </div>
        </div>
        <div class="ui_row_act">
          <a class="bbtn" href="/collection_changer_select?type=1"><span class="br"><span class="bc">Выбрать</span></span></a>
        </div>
      </div>

      <?php if (!empty($wantCol) && !empty($wantPart) && !empty($giveCol) && !empty($givePart)): ?>
        <form action="/collection_changer<?=$fromClub ? '?back=club' : ''?>" method="POST" class="mt10">
          <?=\core\Security::csrfField()?>
          <input type="hidden" name="create_trade" value="1">
          <input type="hidden" name="create_offer" value="1">
          <button type="submit" class="bbtn_submit compact">
            <span class="bbtn"><span class="br"><span class="bc plr5">Разместить предложение</span></span></span>
          </button>
        </form>
      <?php endif; ?>
    <?php endif; ?>
  </div></div></div></div></div>
</div>
<?php endif; ?>

<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_14">
    <div class="cntr mt3 mb7 font_15 bold">Доступные предложения</div>
    <?php if (empty($otherOffers)): ?>
      <div class="marea_empty">В клубе пока нет активных предложений обмена</div>
    <?php else: ?>
      <?php foreach ($otherOffers as $idx => $off): ?>
        <?php
          $wDef = \core\Collection::$definitions[$off['want_coll']];
          $gDef = \core\Collection::$definitions[$off['give_coll']];
          $viewerHasPart = ($collModel->getCollection($myId, $off['want_coll'])['parts'][$off['want_part']]['count'] ?? 0) > 0;
        ?>
        <?php if ($idx > 0): ?><div class="hr mar4tb"></div><?php endif; ?>
        <div class="ui_row">
          <div class="ui_row_body">
            <div class="ui_row_title">
              <a href="/view_profile?pet_id=<?=(int)$off['user_id']?>" class="orange_dark2"><?=\core\Security::escape($off['user_name'])?></a>
            </div>
            <div class="ui_row_sub">
              Хочет: <span class="green_dark bold"><?=\core\Security::escape($wDef['parts'][$off['want_part']])?></span><br>
              Отдаёт: <span class="orange_dark2 bold"><?=\core\Security::escape($gDef['parts'][$off['give_part']])?></span>
            </div>
          </div>
          <div class="ui_row_act">
            <?php if ($core->isBanned()): ?>
              <span class="c_gray font_12">Недоступно</span>
            <?php elseif ($viewerHasPart): ?>
              <form method="POST" action="/collection_changer<?=$fromClub ? '?back=club' : ''?>" class="inline_form">
                <?=\core\Security::csrfField()?>
                <input type="hidden" name="accept_trade" value="<?=(int)$off['id']?>">
                <button type="submit" class="bbtn_submit compact">
                  <span class="bbtn"><span class="br"><span class="bc">Обменять <img src="/view/image/icons/coin.png" class="price_img" alt="">10</span></span></span>
                </button>
              </form>
            <?php else: ?>
              <span class="c_gray font_12">Нет нужной части</span>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div></div></div></div></div>
</div>

<div class="msg mrg_msg1 mt10 c_brown3">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 left font_12">
    <ul>
      <li>Можно обмениваться частями коллекций с другими игроками вашего клуба.</li>
      <li>Обмен идёт один к одному.</li>
      <li>При обмене с каждого игрока взимается пошлина <img src="/view/image/icons/coin.png" class="price_img" alt="">10 монет.</li>
    </ul>
  </div></div></div></div></div>
</div>

<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="<?=$backHref?>" class="mb_ttl back"><span><?=$backLabel?></span></a></div></div></div>
  </div></div></div></div></div>
</div>
