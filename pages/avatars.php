<?php
  $avaFlashOk = $_SESSION['flash_ok'] ?? null;
  $avaFlashErr = $_SESSION['avatar_err'] ?? ($_SESSION['flash_err'] ?? null);
  $avaNeedCoins = isset($_SESSION['avatar_need_coins']) ? (int)$_SESSION['avatar_need_coins'] : 0;
  unset($_SESSION['flash_ok'], $_SESSION['flash_err'], $_SESSION['avatar_err'], $_SESSION['avatar_need_coins']);

  if ($avaNeedCoins <= 0 && isset($error)) {
    if (is_numeric($error)) {
      $avaNeedCoins = (int)$error;
    } else {
      $avaFlashErr = (string)$error;
    }
  }

  $confirmBuyId = isset($_GET['confirm_buy']) ? (int)$_GET['confirm_buy'] : 0;
  $confirmAva = null;
  if ($confirmBuyId > 0) {
    $searchPool = isset($ava_list) && is_array($ava_list) ? $ava_list : $copp_ava_list;
    foreach ($searchPool as $aItem) {
      if ((int)$aItem['id'] === $confirmBuyId) {
        $confirmAva = $aItem;
        break;
      }
    }
  }
  $curPageNum = max(1, (int)$page_num);
?>
<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc">Сменить вид питомца</div>
  </div>
</div>

<?php if ($avaNeedCoins > 0): ?>
  <div class="lplate warning mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      Вам не хватает <img src="/view/image/icons/coin.png" class="price_img" alt=""><?=$avaNeedCoins?> <?=\core\Core::numWord($avaNeedCoins, 'монеты', 'монет', 'монет')?>
    </div></div></div>
  </div>
<?php elseif (!empty($avaFlashErr)): ?>
  <div class="lplate warning mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <?=\core\Security::escape($avaFlashErr)?>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($avaFlashOk)): ?>
  <div class="lplate succes mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <?=\core\Security::escape($avaFlashOk)?>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if ($confirmAva && !array_key_exists($confirmAva['id'], $g_pets)): ?>
  <div class="lplate mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <div class="mb5">
        <img src="/view/image/item/avatar<?=(int)$confirmAva['id']?>.png" width="48" height="48" alt=""><br>
        <span class="orange_dark2 bold">Купить вид «<?=\core\Security::escape($confirmAva['name'])?>» за <img src="/view/image/icons/coin.png" class="price_img" alt="">500 монет?</span>
      </div>
      <div class="confirm_actions">
        <form method="POST" action="/avatars?page=<?=$curPageNum?>" class="inline_form">
          <?=\core\Security::csrfField()?>
          <input type="hidden" name="buy_avatar" value="<?=(int)$confirmAva['id']?>">
          <button type="submit" class="bbtn_submit compact">
            <span class="bbtn"><span class="br"><span class="bc plr5">Купить за 500</span></span></span>
          </button>
        </form>
        <a href="/avatars?page=<?=$curPageNum?>" class="bbtn_red">
          <span class="br"><span class="bc plr5">Отмена</span></span>
        </a>
      </div>
    </div></div></div>
  </div>
<?php endif; ?>

<?php foreach ($copp_ava_list as $ava):
  $isCur = ((int)$core->user['pet'] === (int)$ava['id']);
  $isOwned = array_key_exists($ava['id'], $g_pets);
?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="ui_row">
        <div class="ui_row_ico">
          <img src="/view/image/item/avatar<?=(int)$ava['id']?>.png" alt="">
        </div>
        <div class="ui_row_body">
          <div class="ui_row_title c_orange4"><?=\core\Security::escape($ava['name'])?></div>
          <div class="ui_row_sub">
            <?php if ($isCur): ?>
              <span class="c_green bold">Выбран сейчас</span>
            <?php elseif ($isOwned): ?>
              <span class="c_brown3">Открыт в коллекции</span>
            <?php else: ?>
              <span class="c_gray">Доступен к покупке</span>
            <?php endif; ?>
          </div>
        </div>
        <div class="ui_row_act">
          <?php if ($isCur): ?>
            <span class="c_green bold font_12"><img class="price_img" src="/view/image/icons/ok.png" alt=""> Текущий</span>
          <?php elseif ($isOwned): ?>
            <form method="POST" action="/avatars?page=<?=$curPageNum?>" class="inline_form">
              <?=\core\Security::csrfField()?>
              <input type="hidden" name="select_avatar" value="<?=(int)$ava['id']?>">
              <button type="submit" class="bbtn_submit compact">
                <span class="bbtn"><span class="br"><span class="bc">Выбрать</span></span></span>
              </button>
            </form>
          <?php else: ?>
            <a href="/avatars?page=<?=$curPageNum?>&amp;confirm_buy=<?=(int)$ava['id']?>" class="bbtn">
              <span class="br"><span class="bc">Купить <img src="/view/image/icons/coin.png" class="price_img" alt="">500</span></span>
            </a>
          <?php endif; ?>
        </div>
      </div>
    </div></div></div></div></div>
  </div>
<?php endforeach; ?>

<div class="msg mrg_msg1 mt10 c_brown">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <?=$core::renderPagination($curPageNum, isset($maxpage) ? (int)$maxpage : 2)?>
  </div></div></div></div></div>
</div>

<div class="msg mrg_msg1 mt5 c_brown3">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_12">
    В любой момент можно сменить вид питомца, выбрав его из купленных, либо открыть новый.
  </div></div></div></div></div>
</div>

<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/profile" class="mb_ttl back"><span>Назад</span></a>
    </div></div></div>
  </div></div></div></div></div>
</div>
