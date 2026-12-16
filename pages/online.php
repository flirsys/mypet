<?php
  $onlFlashOk = $_SESSION['flash_ok'] ?? null;
  $onlFlashErr = $_SESSION['flash_err'] ?? null;
  unset($_SESSION['flash_ok'], $_SESSION['flash_err']);
  $noticeMsg = !empty($msg) ? $msg : $onlFlashOk;
?>
<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc">Питомцы онлайн</div>
  </div>
</div>

<?php if (!empty($onlFlashErr)): ?>
  <div class="lplate warning mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4"><?=\core\Security::escape($onlFlashErr)?></div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($noticeMsg)): ?>
  <div class="lplate succes mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <?=\core\Security::escape($noticeMsg)?>
    </div></div></div>
  </div>
<?php endif; ?>

<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="tab_bar">
      <a class="<?=$isClubOnly ? 'online_link0' : 'online_link1'?>" href="/online<?=!empty($clubBack) ? '?club_back=' . (int)$clubBack : ''?>">Все</a>
      <img src="/view/img/ico16-separator.png" width="16" height="16" alt="|">
      <a class="<?=$isClubOnly ? 'online_link1' : 'online_link0'?>" href="/online?club=true<?=!empty($clubBack) ? '&amp;club_back=' . (int)$clubBack : ''?>">Без клуба</a>
    </div>
  </div></div></div></div></div>
</div>

<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_14 left cntr">
    <table class="tlist mt5 mb5">
      <tbody>
        <tr class="c_black tlheader">
          <td class="left">Питомец</td>
          <td>Красота</td>
          <td>Уровень</td>
        </tr>
        <?php if (empty($list)): ?>
          <tr>
            <td colspan="3" class="cntr p10 c_gray">Игроков не найдено</td>
          </tr>
        <?php else: ?>
          <?php foreach ($list as $pet):
            $petAva = \core\Races::getSmallAvatar(isset($pet['pet']) ? (int)$pet['pet'] : 1);
          ?>
            <tr>
              <td class="left best_name">
                <img class="price_img" src="<?=$petAva?>" alt="">
                <a class="c_brown3 bold td_un" href="/view_profile?pet_id=<?=(int)$pet['id']?>"><?=\core\Security::escape($pet['name'])?></a>
                <?php if ($canInvite && $isClubOnly && (int)$pet['id'] !== (int)$myId): ?>
                  <form method="POST" action="/invite" class="inline_form">
                    <?=\core\Security::csrfField()?>
                    <input type="hidden" name="user_id" value="<?=(int)$pet['id']?>">
                    <input type="hidden" name="back" value="<?=(int)$clubBack?>">
                    <button type="submit" class="btn_link_submit tdn" title="Пригласить в клуб">
                      <img src="/view/image/icons/plus.png" height="16" class="price_img" alt="+">
                    </button>
                  </form>
                <?php endif; ?>
              </td>
              <td class="cntr">
                <img class="price_img" src="/view/image/icons/beauty.png" alt=""><?=$core->formatNumber((int)($pet['beauty'] ?? 0))?>
              </td>
              <td class="cntr">
                <img class="price_img" src="/view/image/icons/level.png" alt=""><b><?=(int)$pet['level']?></b>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>

    <?php
      $queryParts = [];
      if ($isClubOnly) $queryParts[] = 'club=true';
      if (!empty($clubBack)) $queryParts[] = 'club_back=' . (int)$clubBack;
      $basePgn = '/online' . (!empty($queryParts) ? '?' . implode('&', $queryParts) : '');
    ?>
    <?=$core::renderPagination($page_num, $maxpage, $basePgn)?>
  </div></div></div></div></div>
</div>

<div class="msg mrg_msg1 mt10 c_brown3">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_12">
    Список активных игроков за последние 5 минут
  </div></div></div></div></div>
</div>

<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/search_pet?back=1" class="mb_ttl search"><span>Поиск питомца</span></a>
    </div></div></div>
    <?php if (!empty($clubBack)): ?>
      <div class="mbtn"><div class="mb_r"><div class="mb_c">
        <a href="/reception?id=<?=(int)$clubBack?>" class="mb_ttl back"><span>Назад в клуб</span></a>
      </div></div></div>
    <?php else: ?>
      <div class="mbtn"><div class="mb_r"><div class="mb_c">
        <a href="/" class="mb_ttl back"><span>Назад</span></a>
      </div></div></div>
    <?php endif; ?>
  </div></div></div></div></div>
</div>
