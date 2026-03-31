<style>
    .verticaltext {
        writing-mode: vertical-rl;
        text-orientation: mixed;
    }
    .form-control.is-invalid {
        background-image: none;
    }
    .border-unset {
        border: unset;
    }
    .font-size-10 {
        font-size: 10px;
    }
</style>

<div class="row m-t-15">
    <div class="col-sm-12">
        <div class="row">
            <div class="col-sm-12 m-b-20">
                Add pricing for <b><?= ucwords($plan_details->plan_name); ?></b>
            </div>
            <div class="col-sm-12 ">
                <form method="post" action="<?= current_url(); ?>" enctype="multipart/form-data">
                    <div class="table-responsive">
                        <table class="table table-hover table-sm">
                            <thead>
                                <tr class="p-t-10 sticky-top">
                                    <th>#</th>
                                    <th>Name</th>
                                    <th colspan="2">Charges (Applicable Whichever is Higher)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    if($couriers) { foreach ($couriers as $courier) {
                                        $landing = !empty($landing_price[$courier->id]) ? $landing_price[$courier->id] : '';
                                ?>
                                <tr>
                                    <td rowspan="17" class="align-middle">
                                        <b><?= $courier->name; ?></b>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-gray-400">Fuel Surcharge</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td colspan="2">
                                        <div class="input-group">
                                            <input required="" name="pricing[<?= $courier->id; ?>][fuel_surcharge_percentage_on_base_rate]" type="text" value="<?= set_value("pricing[{$courier->id}][fuel_surcharge_percentage_on_base_rate]", (!empty($landing['fuel_surcharge_percentage_on_base_rate']) ? $landing['fuel_surcharge_percentage_on_base_rate'] : '0')) ?>" class="form-control" required="">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text border-unset">(% on Base Rate)</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-gray-400">Docket Charges</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td colspan="2">
                                        <div class="input-group">
                                            <input required="" name="pricing[<?= $courier->id; ?>][docket_charges]" type="text" value="<?= set_value("pricing[{$courier->id}][docket_charges]", (!empty($landing['docket_charges']) ? $landing['docket_charges'] : '0')) ?>" class="form-control" required="">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text border-unset">(Per Docket)</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-gray-400">Weight/Freight</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input required="" name="pricing[<?= $courier->id; ?>][weight_per_docket]" type="text" value="<?= set_value("pricing[{$courier->id}][weight_per_docket]", (!empty($landing['weight_per_docket']) ? $landing['weight_per_docket'] : '0')) ?>" class="form-control" required="">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text border-unset">(Per Docket)</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input required="" name="pricing[<?= $courier->id; ?>][weight_per_kg]" type="text" value="<?= set_value("pricing[{$courier->id}][weight_per_kg]", (!empty($landing['weight_per_kg']) ? $landing['weight_per_kg'] : '0')) ?>" class="form-control" required="">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text border-unset">(Per Kg)</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-gray-400">FOV</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input required="" name="pricing[<?= $courier->id; ?>][fov_minimum]" type="text" value="<?= set_value("pricing[{$courier->id}][fov_minimum]", (!empty($landing['fov_minimum']) ? $landing['fov_minimum'] : '0')) ?>" class="form-control" required="">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text border-unset">(Per Docket)</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input required="" name="pricing[<?= $courier->id; ?>][fov_invoice]" type="text" value="<?= set_value("pricing[{$courier->id}][fov_invoice]", (!empty($landing['fov_invoice']) ? $landing['fov_invoice'] : '0')) ?>" class="form-control" required="">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text border-unset">(% of the invoice value)</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-gray-400">FOD/ To Pay Charges</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td colspan="2">
                                        <div class="input-group">
                                            <input required="" name="pricing[<?= $courier->id; ?>][fod_per_docket]" type="text" value="<?= set_value("pricing[{$courier->id}][fod_per_docket]", (!empty($landing['fod_per_docket']) ? $landing['fod_per_docket'] : '0')) ?>" class="form-control" required="">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text border-unset">(Per Docket)</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-gray-400">RTO Charges</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td colspan="2">
                                        <div class="input-group">
                                            <input required="" name="pricing[<?= $courier->id; ?>][rto_charges]" type="text" value="<?= set_value("pricing[{$courier->id}][rto_charges]", (!empty($landing['rto_charges']) ? $landing['rto_charges'] : '0')) ?>" class="form-control" required="">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text border-unset">(per Kg in addition to contract rates applicable for destination)</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-gray-400">GST Percentage</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td colspan="2">
                                        <div class="input-group">
                                            <input required="" name="pricing[<?= $courier->id; ?>][gst_percentage]" type="text" value="<?= set_value("pricing[{$courier->id}][gst_percentage]", (!empty($landing['gst_percentage']) ? $landing['gst_percentage'] : '18')) ?>" class="form-control" required="" readonly="">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text border-unset">(As applicable – 18% (Subject to change as per govt. policies))</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-gray-400">Delivery Attempts<span class="font-size-10">&nbsp;(will be charged from 2nd attempt for delivery)</span></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input required="" name="pricing[<?= $courier->id; ?>][delivery_attempts_per_docket]" type="text" value="<?= set_value("pricing[{$courier->id}][delivery_attempts_per_docket]", (!empty($landing['delivery_attempts_per_docket']) ? $landing['delivery_attempts_per_docket'] : '0')) ?>" class="form-control" required="">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text border-unset">(Per Docket)</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input required="" name="pricing[<?= $courier->id; ?>][delivery_attempts_per_kg]" type="text" value="<?= set_value("pricing[{$courier->id}][delivery_attempts_per_kg]", (!empty($landing['delivery_attempts_per_kg']) ? $landing['delivery_attempts_per_kg'] : '0')) ?>" class="form-control" required="">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text border-unset">(Per Kg)</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-gray-400">Demurrage Charges<span class="font-size-10">&nbsp;(In case of non-acceptance of material and storage in our warehouse within 2 days)</span></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input required="" name="pricing[<?= $courier->id; ?>][demurrage_charges_per_docket]" type="text" value="<?= set_value("pricing[{$courier->id}][demurrage_charges_per_docket]", (!empty($landing['demurrage_charges_per_docket']) ? $landing['demurrage_charges_per_docket'] : '0')) ?>" class="form-control" required="">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text border-unset">(Per Docket)</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input required="" name="pricing[<?= $courier->id; ?>][demurrage_charges_per_kg]" type="text" value="<?= set_value("pricing[{$courier->id}][demurrage_charges_per_kg]", (!empty($landing['demurrage_charges_per_kg']) ? $landing['demurrage_charges_per_kg'] : '0')) ?>" class="form-control" required="">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text border-unset">(Per Kg)</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-gray-400">ODA Charges</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input required="" name="pricing[<?= $courier->id; ?>][oda_charges_per_docket]" type="text" value="<?= set_value("pricing[{$courier->id}][oda_charges_per_docket]", (!empty($landing['oda_charges_per_docket']) ? $landing['oda_charges_per_docket'] : '0')) ?>" class="form-control" required="">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text border-unset">(Per Docket)</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input required="" name="pricing[<?= $courier->id; ?>][oda_charges_per_kg]" type="text" value="<?= set_value("pricing[{$courier->id}][oda_charges_per_kg]", (!empty($landing['oda_charges_per_kg']) ? $landing['oda_charges_per_kg'] : '0')) ?>" class="form-control" required="">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text border-unset">(Per Kg)</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-gray-400">Green Tax<span class="font-size-10">&nbsp;(Applicable for Delhi City Inbound)</span></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input required="" name="pricing[<?= $courier->id; ?>][green_tax_per_docket]" type="text" value="<?= set_value("pricing[{$courier->id}][green_tax_per_docket]", (!empty($landing['green_tax_per_docket']) ? $landing['green_tax_per_docket'] : '0')) ?>" class="form-control" required="">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text border-unset">(Per Docket)</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input required="" name="pricing[<?= $courier->id; ?>][green_tax_per_kg]" type="text" value="<?= set_value("pricing[{$courier->id}][green_tax_per_kg]", (!empty($landing['green_tax_per_kg']) ? $landing['green_tax_per_kg'] : '0')) ?>" class="form-control" required="">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text border-unset">(Per Kg)</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-gray-400">Open Pick-up/Delivery</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input required="" name="pricing[<?= $courier->id; ?>][open_pickup_delivery_per_docket]" type="text" value="<?= set_value("pricing[{$courier->id}][open_pickup_delivery_per_docket]", (!empty($landing['open_pickup_delivery_per_docket']) ? $landing['open_pickup_delivery_per_docket'] : '0')) ?>" class="form-control" required="">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text border-unset">(Per Docket)</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input required="" name="pricing[<?= $courier->id; ?>][open_pickup_delivery_per_kg]" type="text" value="<?= set_value("pricing[{$courier->id}][open_pickup_delivery_per_kg]", (!empty($landing['open_pickup_delivery_per_kg']) ? $landing['open_pickup_delivery_per_kg'] : '0')) ?>" class="form-control" required="">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text border-unset">(Per Kg)</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-gray-400">Holiday Delivery<span class="font-size-10">&nbsp;(Applicable on Sunday’s and Public Holiday’s)</span></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input required="" name="pricing[<?= $courier->id; ?>][holiday_delivery_per_docket]" type="text" value="<?= set_value("pricing[{$courier->id}][holiday_delivery_per_docket]", (!empty($landing['holiday_delivery_per_docket']) ? $landing['holiday_delivery_per_docket'] : '0')) ?>" class="form-control" required="">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text border-unset">(Per Docket)</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input required="" name="pricing[<?= $courier->id; ?>][holiday_delivery_per_kg]" type="text" value="<?= set_value("pricing[{$courier->id}][holiday_delivery_per_kg]", (!empty($landing['holiday_delivery_per_kg']) ? $landing['holiday_delivery_per_kg'] : '0')) ?>" class="form-control" required="">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text border-unset">(Per Kg)</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-gray-400">Appointment Delivery Charges</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input required="" name="pricing[<?= $courier->id; ?>][appointment_delivery_charges_per_docket]" type="text" value="<?= set_value("pricing[{$courier->id}][appointment_delivery_charges_per_docket]", (!empty($landing['appointment_delivery_charges_per_docket']) ? $landing['appointment_delivery_charges_per_docket'] : '0')) ?>" class="form-control" required="">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text border-unset">(Per Docket)</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input required="" name="pricing[<?= $courier->id; ?>][appointment_delivery_charges_per_kg]" type="text" value="<?= set_value("pricing[{$courier->id}][appointment_delivery_charges_per_kg]", (!empty($landing['appointment_delivery_charges_per_kg']) ? $landing['appointment_delivery_charges_per_kg'] : '0')) ?>" class="form-control" required="">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text border-unset">(Per Kg)</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-gray-400">Max Liability</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td colspan="2">
                                        <div class="input-group">
                                            <input required="" name="pricing[<?= $courier->id; ?>][max_liability]" type="text" value="<?= set_value("pricing[{$courier->id}][max_liability]", (!empty($landing['max_liability']) ? $landing['max_liability'] : '0')) ?>" class="form-control" required="">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text border-unset">(Liability of ₹ 2,000/- & above ₹ 2,000/- COF to be issued for lost, damage or pilferage)</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-gray-400">Handling Of Shipment</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input required="" name="pricing[<?= $courier->id; ?>][handling_of_shipment_per_kg_50_to_75]" type="text" value="<?= set_value("pricing[{$courier->id}][handling_of_shipment_per_kg_50_to_75]", (!empty($landing['handling_of_shipment_per_kg_50_to_75']) ? $landing['handling_of_shipment_per_kg_50_to_75'] : '0')) ?>" class="form-control" required="">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text border-unset">(Weight: Per Kg 50 to 75)</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input required="" name="pricing[<?= $courier->id; ?>][handling_of_shipment_per_kg_76_to_100]" type="text" value="<?= set_value("pricing[{$courier->id}][handling_of_shipment_per_kg_76_to_100]", (!empty($landing['handling_of_shipment_per_kg_76_to_100']) ? $landing['handling_of_shipment_per_kg_76_to_100'] : '0')) ?>" class="form-control" required="">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text border-unset">(Weight: Per Kg 76 to 100)</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-gray-400">Additional Services</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input required="" name="pricing[<?= $courier->id; ?>][additional_services_above_ground_floor_per_kg]" type="text" value="<?= set_value("pricing[{$courier->id}][additional_services_above_ground_floor_per_kg]", (!empty($landing['additional_services_above_ground_floor_per_kg']) ? $landing['additional_services_above_ground_floor_per_kg'] : '0')) ?>" class="form-control" required="">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text border-unset">(Above Ground Floor Per Kg)</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input required="" name="pricing[<?= $courier->id; ?>][additional_services_volume_conversion_cft]" type="text" value="<?= set_value("pricing[{$courier->id}][additional_services_volume_conversion_cft]", (!empty($landing['additional_services_volume_conversion_cft']) ? $landing['additional_services_volume_conversion_cft'] : '0')) ?>" class="form-control" required="">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text border-unset">(Volume Conversion => 1 CFT = 8 Kg)</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr style="border-top-style: solid; border-color:#33D2FF">
                                    <td colspan="4"></td>
                                </tr>
                                <?php } } ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="form-group text-right">
                        <button type="submit" style="margin-top: 20px;" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>