## FCM Notification Types (App Integration Guide)

This file lists **all FCM notification types** used in the JeelFlow Points / Redeem module, with:

- **type**: identifier for notification
- **screen**: suggested screen to open in the mobile app
- **Where it fires**: backend file / flow
- **Short description**: when and why it is sent
- **Server → FCM HTTP v1 sample**: how we call FCM
- **Mobile received sample**: what Android / iOS see in `notification` + `data`

All payloads are sent as **FCM data messages**; values are strings unless noted.

---

### 1. Points Received

- **type**: `points_received`  
- **screen**: `points_ledger`  
- **Where it fires**:
  - `helpers/redeem_point_helper.php` → `sendRedeemPointsReceivedNotification()`
  - Called from `sharePoints()` when **admin or any user shares points** (web or app), and from API `api/redeem_user_share_points_enhanced.php`.
- **Short description**:
  - Sent to the **receiver** when points are shared from one user to another.

**Server → FCM HTTP v1 (simplified)**

```json
{
  "message": {
    "token": "<FCM_TOKEN>",
    "notification": {
      "title": "Points Received",
      "body": "You have received 100 points from Admin."
    },
    "data": {
      "message": "You have received 100 points from Admin.",
      "type": "points_received",
      "screen": "points_ledger",
      "points": "100",
      "from_user_id": "0",
      "to_user_id": "5",
      "company_id": "1",
      "transaction_id": "42"
    }
  }
}
```

**Main payload keys**

- `type`: `"points_received"`
- `screen`: `"points_ledger"`
- `message`: e.g. `"You have received 100 points from Admin."`
- `points`: points received
- `from_user_id`: sender user ID (`"0"` = Super-Admin)
- `to_user_id`: receiver user ID
- `company_id`: company id
- `transaction_id` (optional): credit transaction id for deep-link to a specific entry

**App behaviour (recommended)**

- If `type == "points_received"`:
  - Open Points / Ledger screen (`screen == "points_ledger"`), optionally deep-link using `transaction_id`.

**Mobile-side received shape (what app reads)**

```json
{
  "notification": {
    "title": "Points Received",
    "body": "You have received 100 points from Admin."
  },
  "data": {
    "message": "You have received 100 points from Admin.",
    "type": "points_received",
    "screen": "points_ledger",
    "points": "100",
    "from_user_id": "0",
    "to_user_id": "5",
    "company_id": "1",
    "transaction_id": "42"
  }
}
```

---

### 2. Gift Status (Approve / Reject / Dispatch)

- **type**: `gift_status`  
- **screen**: `gift_request_detail`  
- **Where it fires**:
  - `helpers/redeem_point_helper.php` → `sendRedeemGiftStatusNotification()`
  - **Approve / Reject (API)**: `api/redeem_gift_approve_reject.php`
    - After admin approves or rejects a gift request.
  - **Dispatch from admin panel**: `redeem_request_for_gift-form.php`
    - After admin sets Status = `Dispatch` for a request and saves.
- **Short description**:
  - Notifies the **requesting user** about status changes of their gift request:
    - `approved` – request approved and points deducted.
    - `rejected` – request rejected.
    - `dispatch` – gift has been dispatched.

**Main payload keys**

- `type`: `"gift_status"`
- `screen`: `"gift_request_detail"`
- `message`: human-readable message (approved / rejected / dispatched)
- `status`: `"approved"`, `"rejected"`, `"dispatch"` (or other future status, lowercase)
- `request_id`: `redeem_user_request_for_gift.id`
- `user_id`: requester `redeem_user.id`
- `company_id`: company id
- `product_name`: gift product name
- `product_point`: points cost of the product

**App behaviour (recommended)**

- If `type == "gift_status"`:
  - Open **Gift Request Detail** screen (`screen == "gift_request_detail"`) for `request_id`.
  - Use `status` to show different UI (e.g. Approved, Rejected, Dispatched).

**Server → FCM HTTP v1 (simplified)**

```json
{
  "message": {
    "token": "<FCM_TOKEN>",
    "notification": {
      "title": "Gift Status",
      "body": "Your gift request for Mug has been approved."
    },
    "data": {
      "message": "Your gift request for Mug has been approved.",
      "type": "gift_status",
      "screen": "gift_request_detail",
      "status": "approved",
      "request_id": "123",
      "user_id": "5",
      "company_id": "1",
      "product_name": "Mug",
      "product_point": "500"
    }
  }
}
```

**Mobile-side received shape**

```json
{
  "notification": {
    "title": "Gift Status",
    "body": "Your gift request for Mug has been approved."
  },
  "data": {
    "message": "Your gift request for Mug has been approved.",
    "type": "gift_status",
    "screen": "gift_request_detail",
    "status": "approved",
    "request_id": "123",
    "user_id": "5",
    "company_id": "1",
    "product_name": "Mug",
    "product_point": "500"
  }
}
```

---

### 3. Partner Verification

- **type**: `partner_verification`  
- **screen**: `partner_verification_status`  
- **Where it fires**:
  - `helpers/redeem_point_helper.php` → `sendPartnerVerificationNotification()`
  - Called by `api/redeem_user_verify.php` after admin verifies or rejects a **Partner role** user.
- **Short description**:
  - Sent **only to Partner role users** when their Partner account is **approved (Active)** or **rejected**.

**Main payload keys**

- `type`: `"partner_verification"`
- `screen`: `"partner_verification_status"`
- `message`: e.g. `"Your Partner account has been verified and activated."` or rejection message.
- `status`: `"verified"` or `"rejected"` (may be other lowercase values if new states are added).
- `user_id`: partner user id
- `company_id`: company id

**App behaviour (recommended)**

- If `type == "partner_verification"`:
  - Open a **Partner Verification / Profile** screen showing current status.
  - Use `status` to show correct state and next steps to the user.

**Server → FCM HTTP v1 (simplified)**

```json
{
  "message": {
    "token": "<FCM_TOKEN>",
    "notification": {
      "title": "Partner Verification",
      "body": "Your Partner account has been verified and activated."
    },
    "data": {
      "message": "Your Partner account has been verified and activated.",
      "type": "partner_verification",
      "screen": "partner_verification_status",
      "status": "verified",
      "user_id": "5",
      "company_id": "1"
    }
  }
}
```

**Mobile-side received shape**

```json
{
  "notification": {
    "title": "Partner Verification",
    "body": "Your Partner account has been verified and activated."
  },
  "data": {
    "message": "Your Partner account has been verified and activated.",
    "type": "partner_verification",
    "screen": "partner_verification_status",
    "status": "verified",
    "user_id": "5",
    "company_id": "1"
  }
}
```

---

### 4. Points Expiry Reminder (Cron)

- **type**: `points_expiry_reminder`  
- **screen**: *(none enforced; app is free to choose)*  
- **Where it fires**:
  - Cron: `crons/redeem_expiry_reminder_notification.php`
  - Sends notifications 0–3 days before points will expire.
- **Short description**:
  - System cron job notifies users that some of their points are going to expire soon.

**Main payload keys**

- `type`: `"points_expiry_reminder"`
- `message`: e.g. `"Your 150 points will expire on 05.03.2026. Redeem them before expiry!"`
- `points`: total points that are going to expire (integer as string)
- `expire_at`: ISO datetime string of the nearest expiry

**App behaviour (recommended)**

- If `type == "points_expiry_reminder"`:
  - Option A: open **Points / Ledger** or **Points Summary** screen.
  - Option B: open a dedicated **“Expiring Points”** view if implemented.
  - At minimum show `message` and let user navigate to redeem section.

**Server → FCM HTTP v1 (simplified)**

```json
{
  "message": {
    "token": "<FCM_TOKEN>",
    "notification": {
      "title": "Points Expiring Soon",
      "body": "Your 150 points will expire on 05.03.2026. Redeem them before expiry!"
    },
    "data": {
      "message": "Your 150 points will expire on 05.03.2026. Redeem them before expiry!",
      "type": "points_expiry_reminder",
      "points": "150",
      "expire_at": "2026-03-05 23:59:59"
    }
  }
}
```

**Mobile-side received shape**

```json
{
  "notification": {
    "title": "Points Expiring Soon",
    "body": "Your 150 points will expire on 05.03.2026. Redeem them before expiry!"
  },
  "data": {
    "message": "Your 150 points will expire on 05.03.2026. Redeem them before expiry!",
    "type": "points_expiry_reminder",
    "points": "150",
    "expire_at": "2026-03-05 23:59:59"
  }
}
```

---

### 5. Test Notification (Developer Tool)

- **type**: `test`  
- **screen**: optional, as provided by tester  
- **Where it fires**:
  - `api/redeem_fcm_send_test.php` – FCM Demo / Postman testing endpoint.
- **Short description**:
  - For internal testing only, not used by production flows.

**Main payload keys**

- `type`: `"test"`
- `message`: test message
- `title`: notification title
- Optional test keys (if passed in request):
  - `screen`
  - `totalPoints`
  - `redeem_id`

**App behaviour (recommended)**

- Treat as debug / non-production; can be handled generically or ignored in release builds.

**Server → FCM HTTP v1 (simplified)**

```json
{
  "message": {
    "token": "<FCM_TOKEN>",
    "notification": {
      "title": "Test Notification",
      "body": "This is a test message from FCM Demo."
    },
    "data": {
      "message": "This is a test message from FCM Demo.",
      "type": "test",
      "title": "Test Notification",
      "screen": "Home",
      "totalPoints": "5000",
      "redeem_id": "0"
    }
  }
}
```

**Mobile-side received shape**

```json
{
  "notification": {
    "title": "Test Notification",
    "body": "This is a test message from FCM Demo."
  },
  "data": {
    "message": "This is a test message from FCM Demo.",
    "type": "test",
    "title": "Test Notification",
    "screen": "Home",
    "totalPoints": "5000",
    "redeem_id": "0"
  }
}
```

---

### Quick routing summary

| type                    | screen                     | Open screen                                       |
|-------------------------|----------------------------|---------------------------------------------------|
| `points_received`       | `points_ledger`            | Points / Ledger (transaction list)                |
| `gift_status`           | `gift_request_detail`      | Gift Request Detail for `request_id`              |
| `partner_verification`  | `partner_verification_status` | Partner verification / profile status screen  |
| `points_expiry_reminder`| *(app-defined)*            | Expiring points / Points overview                 |
| `test`                  | *(optional)*               | Developer test only                               |

