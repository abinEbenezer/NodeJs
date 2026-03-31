Dear Customer, Your order with <?php
switch ($shipment->courier_id) {
    case '1':
    case '6':
    case '7':
    case '11':
        echo 'Delhivery';
        break;
    case '2':
        echo 'FedEx';
        break;
    case '8':
    case '9':
        echo 'DTDC';
        break;
    case '3':
        echo 'XpressBees';
        break;
    case '4':
        echo 'Shadowfax';
        break;
    case '5':
        echo 'Bluedart';
        break;
    case '10':
        echo 'Ecom';
        break;
    default:
}
?> tracking no. <?= $shipment->awb_number; ?> was un-delivered. Click here to update delivery details: http://ordr.live/n/<?= $ndr->shipment_id; ?>/<?= $ndr->id; ?>