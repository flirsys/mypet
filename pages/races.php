<?php
  $winsDone = min(2, (int)$userRaces['wins_today']);
  $questPct = (int)round(($winsDone / 2) * 100);
  $claimed = (int)$userRaces['reward_claimed'] === 1;
?>

<?php if ($showHelp): ?>
  <div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc">Правила скачек</div></div></div>

  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_14">
      <div class="cntr">
        <div class="mt10 mb20">
          <img src="/view/image/races.png" alt="Скачки">
        </div>

        <div class="mt10 mb20 left font_13" style="margin-left: 7px;">
          Скачки &ndash; это соревнование между игроками. Скачки проходят в виде забегов, в забеге участвует 5 игроков.
        </div>

        <div class="mt10 mb20 left font_13" style="margin-left: 7px;">
          Цель &ndash; прийти к финишу быстрее других. Победители получают награды: чем выше место, тем больше награда.
        </div>

        <div class="mt10 mb20 left font_13" style="margin-left: 7px;">
          Каждый питомец управляет своей лошадью. Скорость лошадки зависит от красоты и ловкости питомца.
        </div>

        <div class="mt10 mb20 left font_14 c_orange4" style="margin-left: 7px;">
          Управление
        </div>

        <div class="mt10 mb20 left font_13" style="margin-left: 7px;">
          Для управления доступны три кнопки:<br><br>
          <span class="c_green">Бежать</span> &ndash; ускоряет бег лошади. Время от времени нужно нажимать на эту кнопку, чтобы сохранить скорость.
        </div>

        <div class="mt10 mb20 left font_13" style="margin-left: 7px;">
          <span class="c_green">Толкнуть</span> &ndash; замедляет оппонента и отодвигает его назад. Позволяет препятствовать выигрышу других участников. Толкнуть можно только того участника, кто является вашей целью.
        </div>

        <div class="mt10 mb5 left font_13" style="margin-left: 7px;">
          <span class="c_green">Сменить</span> &ndash; меняет цель. <b>Подсказка</b>: если кликнуть на лошадь другого участника, то сразу выполнится и смена цели, и толкание.
        </div>
      </div>
    </div></div></div></div></div>
  </div>

  <div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/races" class="mb_ttl back">Назад</a></div></div></div>
  </div></div></div></div></div></div>

<?php else: ?>
  <div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc">Скачки</div></div></div>

  <?php if (!empty($raceNotice)): ?>
    <div class="msg mrg_msg1 mt10 c_green">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr font_14 bold">
        <?=htmlspecialchars($raceNotice)?>
      </div></div></div></div></div>
    </div>
  <?php endif; ?>

  <?php if (!empty($raceError)): ?>
    <div class="msg mrg_msg1 mt10 c_brown4">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr warning font_14">
        <?=htmlspecialchars($raceError)?>
      </div></div></div></div></div>
    </div>
  <?php endif; ?>

  <?php if ($state === 'lobby'): ?>
    <!-- LOBBY (1-to-1 mpets.mobi) -->
    <div class="msg mrg_msg1 mt10 c_brown3">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_14">
        <div class="cntr">
          <div class="mt5 mb5">
            <img src="/view/image/races.png" alt="Скачки">
          </div>

          <div class="mt7 mb5 c_orange4">
            Ваш рейтинг: <?=$userRaces['rating']?>
          </div>

          <div class="mb7 c_green small mb2">
            <img src="/view/image/icons/expirience.png" width="16" class="price_img" alt=""><?=htmlspecialchars($league)?>
          </div>

          <div class="mt5 mb5">
            <a href="/races?in_queue=1&amp;r=<?=mt_rand(100, 999)?>" class="bbtn"><span class="br"><span class="bc">Встать в очередь</span></span></a>
          </div>
        </div>
      </div></div></div></div></div>
    </div>

    <div class="msg mrg_msg1 mt10 c_brown3">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4" style="padding: 7px 7px 10px 7px;">
        Скачки &ndash; это состязание на скорость и ловкость.<br>Побеждает сильнейший. <a href="/races?help=1" class="c_green">Правила скачек здесь</a>
      </div></div></div></div></div>
    </div>

    <!-- DAILY QUEST -->
    <div class="msg mrg_msg1 mt10 c_brown3">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
        <div class="mt5 font_13" style="margin-bottom: 7px;">Стань призером скачек 2 раза</div>
        <div class="prg pdark blue m5"><div class="end"><div class="rate" style="width:<?=$questPct?>%;"><div class="rr"><div class="rl"></div></div></div></div></div>
        <div class="mb5">
          <div class="mt7 font_13" style="margin-top: -2px;">
            <div class="mb5">
              <span class="c_gray">Прогресс <?=$winsDone?> из 2</span>
            </div>
            <span>
              Награда: <img class="price_img" src="/view/image/icons/coin.png" alt="">5, <img class="price_img" src="/view/image/icons/heart.png" alt="">300, <img class="price_img" src="/view/image/icons/expirience.png" alt="">300
            </span>
          </div>
        </div>
        <?php if ($winsDone >= 2 && !$claimed): ?>
          <div class="span3">
            <a href="/races?claim_reward=1" class="bbtn mt3 mb5 w160px"><span class="br"><span class="bc">Забрать награду</span></span></a>
          </div>
        <?php elseif ($claimed): ?>
          <div class="c_green small mt5">Награда получена!</div>
        <?php endif; ?>
      </div></div></div></div></div>
    </div>

  <?php elseif ($state === 'race'): ?>
    <!-- ACTIVE RACE TRACK (1-to-1 mpets.mobi .traces + .taction) -->
    <?php
      $pushCharge = (int)($race['push_charge'] ?? 100);
      $fillHeight = (int)round(73 * (max(0, min(100, $pushCharge)) / 100));
      $padTop = max(0, 73 - $fillHeight);
    ?>
    <div class="msg mrg_msg1 mt10 c_brown3">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p10 font_14">

        <div class="races_flag">
          <img src="/view/image/icons/flag.png" alt="">
        </div>

        <div style="margin-right: 10px;">
          <table class="traces" cellpadding="0" cellspacing="0">
            <?php foreach ($race['participants'] as $idx => $p):
              $pct = max(2, min(96, (int)round(($p['distance'] / \core\Races::TRACK_DISTANCE) * 100)));
              $isFinished = ($p['distance'] >= \core\Races::TRACK_DISTANCE);
              $isTarget = ($idx === (int)$race['target_index']);
              $avaSrc = \core\Races::getSmallAvatar((int)$p['pet']);
            ?>
              <?php if (!empty($p['is_player'])): ?>
                <tr>
                  <td class="wi c_orange4">Я</td>
                  <td class="wi">
                    <img class="price_img mt5" src="<?=$avaSrc?>" alt="">
                  </td>
                  <td>
                    <div class="hprg <?=$isFinished ? 'finish' : ''?>">
                      <div class="pback">
                        <div class="ppos" style="width: <?=$pct?>%"></div>
                        <div class="small fr hprg_name c_brown3"><?=htmlspecialchars($p['name'])?></div>
                        <img class="horse" src="/view/image/icons/horse2.png" alt="">
                      </div>
                    </div>
                  </td>
                </tr>
              <?php else: ?>
                <tr>
                  <td class="wi c_orange4">
                    <?php if ($isTarget): ?>
                      <img class="horse" src="/view/image/icons/target.png" alt="">
                    <?php endif; ?>
                  </td>
                  <td class="wi">
                    <a href="/races?attack=<?=$idx?>&amp;r=<?=mt_rand(10, 999)?>">
                      <img class="price_img mt5" src="<?=$avaSrc?>" alt="">
                    </a>
                  </td>
                  <td>
                    <div class="hprg <?=$isFinished ? 'finish' : ''?>">
                      <div class="pback">
                        <div class="ppos" style="width: <?=$pct?>%"></div>
                        <a href="/races?attack=<?=$idx?>&amp;r=<?=mt_rand(10, 999)?>">
                          <img class="horse" src="/view/image/icons/horse2.png" alt="">
                        </a>
                        <div class="small fr" style="color: silver; padding-top: 4px; padding-left: 15px; white-space: nowrap">
                          <?=htmlspecialchars($p['name'])?>
                        </div>
                      </div>
                    </div>
                  </td>
                </tr>
              <?php endif; ?>
            <?php endforeach; ?>
          </table>

          <center>
            <table class="taction" cellpadding="0" cellspacing="0">
              <tr>
                <td>
                  <a class="abtn" href="/races?change=1&amp;r=<?=mt_rand(10, 999)?>">
                    <img src="/view/image/icons/target_48.png" width="48" height="48" alt="">
                  </a>
                  <div class="acaption">Сменить</div>
                </td>
                <td>
                  <a class="abtn" href="/races?attack=0&amp;r=<?=mt_rand(10, 999)?>">
                    <img src="/view/image/icons/hand.png" width="48" height="48" alt="">
                    <div style="overflow: hidden; width: 70px; max-height: 73px; border-radius: 14px; margin-top: -60px; margin-left: -11px; padding-top: <?=$padTop?>px;">
                      <div style="background-color: green; height: <?=$fillHeight?>px; width: 70px; opacity: 0.3;"></div>
                    </div>
                  </a>
                  <div class="acaption">Толкнуть</div>
                </td>
                <td>
                  <a id="btn_go" class="abtn" href="/races?go=1&amp;r=<?=mt_rand(10, 999)?>">
                    <img src="/view/image/icons/boost.png" width="48" height="48" alt="">
                  </a>
                  <div id="abtn_caption" class="acaption">Бежать</div>
                </td>
              </tr>
            </table>
          </center>
        </div>

      </div></div></div></div></div>
    </div>

    <?php if (!empty($race['log'])): ?>
      <div class="msg mrg_msg1 mt10 c_brown3">
        <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_14">
          <div class="charm_log">
            <?php foreach (array_reverse($race['log']) as $item):
              $color = is_array($item) ? ($item['color'] ?? 'green') : 'green';
              $text  = is_array($item) ? ($item['text'] ?? '') : (string)$item;
            ?>
              <div class="log_item" style="color: <?=htmlspecialchars($color)?>"><?=htmlspecialchars($text)?></div>
            <?php endforeach; ?>
          </div>
        </div></div></div></div></div>
      </div>
    <?php endif; ?>

  <?php elseif ($state === 'finished'): ?>
    <!-- RACE RESULTS (1-to-1 mpets.mobi) -->
    <?php $res = $race['results']; ?>
    <div class="msg mrg_msg1 mt10 c_brown3">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_14">
        <div class="cntr">
          <div class="mt5 mb5 font_16 c_green">Результаты</div>

          <table class="race_results_table">
            <?php foreach ($res['standings'] as $pos => $st):
              $placeNum = $pos + 1;
              $avaSrc = \core\Races::getSmallAvatar((int)$st['pet']);
            ?>
              <tr class="<?=!empty($st['is_player']) ? 'me_row' : ''?>">
                <td class="rr_ava">
                  <img class="price_img" src="<?=$avaSrc?>" alt="">
                </td>
                <td class="rr_name">
                  <?php if ((int)$st['id'] > 0): ?>
                    <a href="/view_profile?pet_id=<?=(int)$st['id']?>" class="<?=!empty($st['is_player']) ? 'bold c_green' : ''?>"><?=htmlspecialchars($st['name'])?></a>
                  <?php else: ?>
                    <?=htmlspecialchars($st['name'])?>
                  <?php endif; ?>
                </td>
                <td class="rr_time c_green"><?=(int)$st['sec']?>с</td>
                <td class="rr_award">
                  <?php if ($placeNum <= 3): ?>
                    <img class="price_img" src="/view/image/icons/award-<?=$placeNum?>.png" alt="">
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </table>

          <div class="race_reward_row">
            <span>Награда:</span>
            <span><img class="price_img" src="/view/image/icons/heart.png" alt=""><?=(int)$res['hearts']?><?php if (!empty($res['exp'])): ?>, <img class="price_img" src="/view/image/icons/expirience.png" alt=""><?=(int)$res['exp']?><?php endif; ?></span>
          </div>
          <?php if (!empty($res['drop_text'])): ?>
            <div class="mb5 font_13 c_green bold">
              Бонус за 1 место: <?=htmlspecialchars($res['drop_text'])?>!
            </div>
          <?php endif; ?>

          <div class="hr3 mt5 mb10"></div>

          <div class="mt7 mb5 c_orange4">
            Ваш рейтинг: <?=$userRaces['rating']?>
            <?php if ((int)$res['rating_change'] >= 0): ?>
              <span class="c_green">(+<?=(int)$res['rating_change']?>)</span>
            <?php else: ?>
              <span class="c_orange">(<?=(int)$res['rating_change']?>)</span>
            <?php endif; ?>
          </div>

          <div class="mb7 c_green small mb2">
            <img src="/view/image/icons/expirience.png" width="16" class="price_img" alt=""><?=htmlspecialchars($league)?>
          </div>

          <div class="mt5 mb5">
            <a href="/races?in_queue=1&amp;r=<?=mt_rand(100, 999)?>" class="bbtn" style="min-width: 185px;"><span class="br"><span class="bc">Встать в очередь</span></span></a>
          </div>
        </div>
      </div></div></div></div></div>
    </div>

    <!-- DAILY QUEST -->
    <div class="msg mrg_msg1 mt10 c_brown3">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
        <div class="mt5 font_13" style="margin-bottom: 7px;">Стань призером скачек 2 раза</div>
        <div class="prg pdark blue m5"><div class="end"><div class="rate" style="width:<?=$questPct?>%;"><div class="rr"><div class="rl"></div></div></div></div></div>
        <div class="mb5">
          <div class="mt7 font_13" style="margin-top: -2px;">
            <div class="mb5">
              <span class="c_gray">Прогресс <?=$winsDone?> из 2</span>
            </div>
            <span>
              Награда: <img class="price_img" src="/view/image/icons/coin.png" alt="">5, <img class="price_img" src="/view/image/icons/heart.png" alt="">300, <img class="price_img" src="/view/image/icons/expirience.png" alt="">300
            </span>
          </div>
        </div>
        <?php if ($winsDone >= 2 && !$claimed): ?>
          <div class="span3">
            <a href="/races?claim_reward=1" class="bbtn mt3 mb5 w160px"><span class="br"><span class="bc">Забрать награду</span></span></a>
          </div>
        <?php elseif ($claimed): ?>
          <div class="c_green small mt5">Награда получена!</div>
        <?php endif; ?>
      </div></div></div></div></div>
    </div>

    <div class="msg mrg_msg1 mt10 c_brown3">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4" style="padding: 7px 7px 10px 7px;">
        Скачки &ndash; это состязание на скорость и ловкость.<br>Побеждает сильнейший. <a href="/races?help=1" class="c_green">Правила скачек здесь</a>
      </div></div></div></div></div>
    </div>
  <?php endif; ?>
<?php endif; ?>
