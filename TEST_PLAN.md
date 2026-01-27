# Test Plan

All tests assume a test database with known rows. Replace inputs with actual test data.

| Test ID | Functionality | Input | Expected Output | Actual Output |
|---|---:|---|---|---|
| T1 | `getConsumerByService` valid | existing service_no `SVC100` | associative array with `name`, `service_no` | (to run) |
| T2 | `getConsumerByService` invalid | non-existing service_no `BAD999` | `null` | (to run) |
| T3 | `getBillsByService` no bills | service_no with no bills | `mysqli_result` with `num_rows==0` | (to run) |
| T4 | `getBillsByService` multiple bills | service_no with bills | `mysqli_result` with `num_rows>0` and rows match DB | (to run) |
| T5 | Integration: page load | authenticated session for `SVC100` | page shows consumer details and bills list | (to run) |

Test report: fill the Actual Output column after executing tests. To run integration tests manually:

1. Create a test account (or use existing test data).
2. Log in as consumer in browser or set `$_SESSION['consumer_service']` via a small script.
3. Open `/consumer_view_bill.php` and verify UI elements, values and statuses.
