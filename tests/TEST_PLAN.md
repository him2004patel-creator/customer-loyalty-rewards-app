# Manual Test Plan

Record actual results before submission. All tests start as Not run.

| ID | Test | Expected result | Actual result |
|---|---|---|---|
| T01 | Register a customer | Account created | Not run |
| T02 | Register duplicate email | Rejected | Not run |
| T03 | Admin creates product and code batch | Codes generated once | Not run |
| T04 | Redeem valid code | Points added once | Not run |
| T05 | Redeem same code twice | Second attempt rejected | Not run |
| T06 | Enter invalid code repeatedly | Rejected and session attempt cap reached | Not run |
| T07 | Redeem reward with sufficient points | Reward request saved and points deducted | Not run |
| T08 | Redeem reward with insufficient points | Rejected, balance unchanged | Not run |
| T09 | Access customer dashboard while logged out | Redirect to login | Not run |
| T10 | Submit form without CSRF token | Request rejected | Not run |
| T11 | Open admin dashboard while logged out | Redirect to admin login | Not run |

Environment: OS ______; XAMPP ______; PHP ______; MariaDB ______; Browser ______; Date ______.
