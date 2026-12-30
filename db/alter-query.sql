/** 21-03-2025  **/
ALTER TABLE `plan_master` CHANGE `status` `status` ENUM('Active','Deactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Active';