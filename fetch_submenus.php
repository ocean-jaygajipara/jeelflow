<?php
include('root/config.php');

$main_menu_id = $_POST['module_id'];
$company_id = $_POST['company_id'];
$company_role_id = $_POST['company_role_id'];

//$permissions = ["View", "Insert", "Update", "Delete", "Print", "excel", "Approval", "All Data", "Personal Data", "Chain Wise"];

// Query to fetch submenus
$qry = "SELECT * FROM sub_menu WHERE main_menu_id = '$main_menu_id' AND status = 'Active' ORDER BY order_by_display ASC";
$result = $ai_db->aiGetQueryObj($qry);

foreach ($result as $submenu) {

    $check_query = "SELECT * FROM company_role_permission WHERE company_id = '" . $company_id . "' AND company_role_id = '" . $company_role_id . "' AND main_menu_id = '" . $main_menu_id . "' AND sub_menu_id = '" . $submenu->id . "'";
    $check_result = $ai_db->aiGetQueryObj($check_query);

    //echo $check_query;die;
    $checked_view = $checked_insert = $checked_update = $checked_delete = $checked_print = $checked_excel = $checked_approval = $checked_all_data = $checked_personal_data = $checked_chain_wise = '';
    if($check_result)
    {

        $checked_view = $check_result[0]->view_flag == 1 ? 'checked' : '';
        $checked_insert = $check_result[0]->insert_flag == 1 ? 'checked' : '';
        $checked_update = $check_result[0]->update_flag == 1 ? 'checked' : '';
        $checked_delete = $check_result[0]->delete_flag == 1 ? 'checked' : '';
        $checked_print = $check_result[0]->print_flag == 1 ? 'checked' : '';
        $checked_excel = $check_result[0]->excel_flag == 1 ? 'checked' : '';
        $checked_approval = $check_result[0]->approval_flag == 1 ? 'checked' : '';
        $checked_all_data = $check_result[0]->all_data_flag == 1 ? 'checked' : '';
        $checked_personal_data = $check_result[0]->personal_data_flag == 1 ? 'checked' : '';
        $checked_chain_wise = $check_result[0]->chain_wise_flag == 1 ? 'checked' : '';
    }
    echo "<tr>
            <td>{$submenu->name}</td>
            <td class='text-center'>
                  <input type='hidden' name='permissions[{$submenu->id}][view]'  value='0'>
                  <input type='checkbox' class='permission-checkbox' name='permissions[{$submenu->id}][view]'  value='1' $checked_view>
             </td>

             <td class='text-center'>
                  <input type='hidden' name='permissions[{$submenu->id}][insert]'  value='0'>
                  <input type='checkbox' class='permission-checkbox' name='permissions[{$submenu->id}][insert]' value='1' $checked_insert>
             </td>

             <td class='text-center'>
                  <input type='hidden' name='permissions[{$submenu->id}][update]'  value='0'>
                  <input type='checkbox' class='permission-checkbox' name='permissions[{$submenu->id}][update]' value='1' $checked_update>
             </td>

             <td class='text-center'>
                  <input type='hidden' name='permissions[{$submenu->id}][delete]'  value='0'>
                  <input type='checkbox' class='permission-checkbox' name='permissions[{$submenu->id}][delete]' value='1' $checked_delete>
             </td>

             <td class='text-center'>
                  <input type='hidden' name='permissions[{$submenu->id}][print]'  value='0'>
                  <input type='checkbox' class='permission-checkbox' name='permissions[{$submenu->id}][print]' value='1' $checked_print>
             </td>

             <td class='text-center'>
                  <input type='hidden' name='permissions[{$submenu->id}][excel]'  value='0'>
                  <input type='checkbox' class='permission-checkbox' name='permissions[{$submenu->id}][excel]' value='1' $checked_excel>
             </td>

             <td class='text-center'>
                  <input type='hidden' name='permissions[{$submenu->id}][approval]'  value='0'>
                  <input type='checkbox' class='permission-checkbox' name='permissions[{$submenu->id}][approval]' value='1' $checked_approval>
             </td>

             <td class='text-center'>
                  <input type='hidden' name='permissions[{$submenu->id}][all_data]'  value='0'>
                  <input type='checkbox' class='permission-checkbox' name='permissions[{$submenu->id}][all_data]' value='1' $checked_all_data>
             </td>

             <td class='text-center'>
                  <input type='hidden' name='permissions[{$submenu->id}][personal_data]'  value='0'>
                  <input type='checkbox' class='permission-checkbox' name='permissions[{$submenu->id}][personal_data]' value='1' $checked_personal_data>
             </td>

             <td class='text-center' style='display:none'>
                  <input type='hidden' name='permissions[{$submenu->id}][chain_wise]'  value='0'>
                  <input type='checkbox' name='permissions[{$submenu->id}][chain_wise]' value='1' $checked_chain_wise>
             </td>

            <td class='text-center'>
                <input type='checkbox' class='check-all'>
            </td>
          </tr>
     ";
}
