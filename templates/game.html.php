<?php
/**
 * @var \Game\Board $board
*/
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Memory Game</title>
    <style>
        td {
            border: 1px solid;
            width: 100px;
            height: 100px;
            text-align: center;
            font-weight: bold;
        }

        td.matched {
            background: green;
            color: white;
        }
        td.open {
            background: yellow;
        }
        td.closed {
            background: red;
        }
        td.closed a {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
            width: 100%;
            color: white;
            text-decoration: none;
        }
        p.error {
            font-weight: bold;
            color: red;
        }
        p.success {
            font-weight: bold;
            color: green;
        }
    </style>
</head>
<body>
    <h1>My Memory Game</h1>

    <table>
    <?php foreach ($board->getRows() as $row): ?>
        <tr>
            <?php foreach ($row->getCards() as $card): ?>
            <td class="<?=$card->isMatched() ? 'matched' : ($card->isOpen() ? 'open' : 'closed')?>">
                <?php if ($card->isOpen() || $card->isMatched()): ?>
                    <?=$card->getValue()?>
                <?php else: ?>
                    <?php if (!$board->isLocked()): ?>
                    <a href="/?open=<?=$row->getYPos()?>,<?=$card->getXPos()?>">?</a>
                    <?php else: ?> ?
                    <?php endif; ?>
                <?php endif; ?>
            </td>
            <?php endforeach; ?>
        </tr>
    <?php endforeach; ?>
    </table>

    <p><?=$board->getFound()?> Paare in <?=$board->getTries()?> Versuchen gefunden</p>

    <p>
        <a href="/?reset=1">Neue Runde</a>
    </p>

    <?php if ($board->getError() !== null): ?>
    <p class="error"><?=$board->getError()?></p>
    <?php endif; ?>

    <?php if ($board->getSuccess() !== null): ?>
        <p class="success"><?=$board->getSuccess()?></p>
    <?php endif; ?>
</body>
</html>