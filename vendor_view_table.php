  <table id="vendor_table" class="table table-bordered nowrap table-striped align-middle dataTable no-footer dtr-inline" style="width: 100%;">
                                                            <thead>
                                                                <tr style="background-color: #f9f9f9;">
                                                                    <th style="width: 20px; text-align: center;">
                                                                        <div class="form-check" style="margin: 0; display: flex; justify-content: center;">
                                                                            <input class="form-check-input fs-base" type="checkbox" id="select_all_header" value="" style="cursor: pointer;">
                                                                        </div>
                                                                    </th>
                                                                    <th style="text-align: center; font-weight: bold;">Action</th>

                                                                    <th style="text-align: center; font-weight: bold;">Sr No.</th>
                                                                    <th style="text-align: center; font-weight: bold;">Company Name</th>
                                                                    <!-- <th style="text-align: center; font-weight: bold;">Customer Type</th> -->
                                                                    <th style="text-align: center; font-weight: bold;">Price List</th>
                                                                    <th style="text-align: center; font-weight: bold;">Team Person Name</th>
                                                                    <th style="text-align: center; font-weight: bold;">Client Code</th>
                                                                    <th style="text-align: center; font-weight: bold;">Customer Details</th>
                                                                    <th style="text-align: center; font-weight: bold;">Mobile No.</th>
                                                                    <th style="text-align: center; font-weight: bold;">Country</th>
                                                                    <th style="text-align: center; font-weight: bold;">State</th>
                                                                    <th style="text-align: center; font-weight: bold;">City</th>
                                                                    <th style="text-align: center; font-weight: bold;">Route</th>
                                                                    <th style="text-align: center; font-weight: bold;">Pincode</th>
                                                                    <th style="text-align: center; font-weight: bold;">Customer Create Date</th>
                                                                    <th style="text-align: center; font-weight: bold;">Status</th>

                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                $counter = 1;
                                                                if (COUNT($result) > 0) {
                                                                    foreach ($result as $row) {
                                                                ?>
                                                                        <tr>
                                                                            <td><input class="form-check-input fs-base checkbox" type="checkbox" name="checked_id[]" id="checked_id" value="<?php echo $row->id; ?>"></td>
                                                                            <td>
                                                                                <div class="dropdown d-inline-block">
                                                                                    <button
                                                                                        class="btn btn-subtle-secondary btn-sm dropdown"
                                                                                        type="button" data-bs-toggle="dropdown"
                                                                                        aria-expanded="false"><i
                                                                                            class="ri-more-fill align-middle"></i></button>
                                                                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                                                        <?php
                                                                                        $actions = [
                                                                                            [
                                                                                                'label' => 'View',
                                                                                                'icon' => 'ri-eye-fill',
                                                                                                'class' => 'text-warning',
                                                                                                'url' => $pageurl . '?mode=view&id=' . $row->id . '&type_id=' . $row->customer_type
                                                                                            ],
                                                                                            [
                                                                                                'label' => 'Edit',
                                                                                                'icon' => 'ri-pencil-fill',
                                                                                                'class' => 'text-info edit-item-btn',
                                                                                                'url' => $pageurl . '?mode=edit&flag=vendor&id=' . $row->id . '&type_id=' . $row->customer_type
                                                                                            ],
                                                                                            [
                                                                                                'label' => 'Delete',
                                                                                                'icon' => 'ri-delete-bin-fill',
                                                                                                'class' => 'text-danger remove-item-btn',
                                                                                                'url' => '#',
                                                                                                'data_url' => $pageurl . '?mode=delete&flag=vendor&id=' . $row->id,
                                                                                                'id' => 'sa-warning'
                                                                                            ]
                                                                                        ];

                                                                                        foreach ($actions as $action) {
                                                                                        ?>
                                                                                            <li>
                                                                                                <a href="<?php echo $action['url']; ?>"
                                                                                                    <?php if (isset($action['data_url'])) { ?> data-url="<?php echo $action['data_url']; ?>" <?php } ?>
                                                                                                    <?php if (isset($action['id'])) { ?> id="<?php echo $action['id']; ?>" <?php } ?>
                                                                                                    class="dropdown-item <?php echo $action['class']; ?>">
                                                                                                    <i class="<?php echo $action['icon']; ?> align-bottom me-2 <?php echo $action['class']; ?>"></i>
                                                                                                    <?php echo $action['label']; ?>
                                                                                                </a>
                                                                                            </li>
                                                                                        <?php
                                                                                        }
                                                                                        ?>
                                                                                        <li>
                                                                                            <a href="javascript:void(0)" onclick="addFollowup(<?php echo $row->id; ?>)"
                                                                                                class="dropdown-item text-info">
                                                                                                <i class="ri-add-box-line align-bottom me-2 text-info"></i> Add Followup
                                                                                            </a>
                                                                                        </li>
                                                                                    </ul>
                                                                                </div>
                                                                            </td>
                                                                            <td><?php echo $counter++; ?></td>


                                                                            <td><?php echo $ai_core->aiGetValue("company", "company_name", "id", $row->company_id); ?>
                                                                            </td>

                                                                            <td><?php echo $ai_core->aiGetValue("pricelist", "price_list_name", "id", $row->pricelist_id); ?></td>
                                                                            <td><?php echo ($row->team_person_id); ?></td>
                                                                            <td><?php echo ($row->client_code); ?></td>
                                                                            <td><b><?php echo $ai_core->aiGetValue("company", "company_name", "id", $row->company_id); ?></b> -> <?php echo ($row->customer_name); ?></td>
                                                                            <td><?php echo ($row->mobile_no); ?></td>
                                                                            <td><?php echo $ai_core->aiGetValue("country", "country_name", "id", $row->country_id); ?>
                                                                            </td>
                                                                            <td><?php echo $ai_core->aiGetValue("state", "state_name", "id", $row->state_id); ?>
                                                                            </td>
                                                                            <td><?php echo $ai_core->aiGetValue("city", "city_name", "id", $row->city_id); ?>
                                                                            </td>
                                                                            <td><?php echo $ai_core->aiGetValue("route", "route_name", "id", $row->route_id); ?></td>

                                                                            <td><?php echo ($row->pincode); ?></td>
                                                                            <td><?php echo formatDateTime($row->created_at); ?></td>

                                                                            <td>
                                                                                <?php if ($row->status == 'Active') { ?>
                                                                                    <a href="<?php echo $pageurl . "?mode=Deactive&id=" . $row->id; ?>"
                                                                                        class="badge bg-danger-subtle text-danger text-uppercase"
                                                                                        style="font-size: 13px; padding: 6px 12px; line-height: 1.4;">
                                                                                        Deactive
                                                                                    </a>
                                                                                <?php } else { ?>
                                                                                    <a href="<?php echo $pageurl . "?mode=Active&id=" . $row->id; ?>"
                                                                                        class="badge bg-success-subtle text-success text-uppercase"
                                                                                        style="font-size: 13px; padding: 6px 12px; line-height: 1.4;">
                                                                                        Active
                                                                                    </a>
                                                                                <?php } ?>
                                                                            </td>



                                                                        </tr>
                                                                <?php }
                                                                } ?>
                                                            </tbody>
                                                        </table>