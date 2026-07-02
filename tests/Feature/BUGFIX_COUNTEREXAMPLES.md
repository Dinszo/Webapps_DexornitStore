# Bug Condition Exploration Test Results

**Test File:** `tests/Feature/CustomerNavigationBugConditionTest.php`

**Date:** 2026-06-10

**Status:** ✅ Test written and executed on UNFIXED code

## Purpose

This test explores the bug condition by encoding the EXPECTED behavior (correct navigation structure) and running it on the UNFIXED code. When the test FAILS, it confirms the bugs exist and provides concrete counterexamples.

## Test Results Summary

**Total Tests:** 6
**Passed:** 2 (preservation checks)
**Failed:** 4 (bug confirmations)

---

## Counterexamples Found (Bug Confirmations)

### ✅ Test 1: Unauthenticated User Can Access Catalog at Homepage
**Status:** PASSED
**Conclusion:** The homepage DOES display products, so this part is working.
**Note:** While products are displayed, the full catalog functionality may still be limited compared to the authenticated version.

---

### ❌ Test 2: Customer Login Redirects to Homepage
**Status:** FAILED ⚠️
**Expected:** Customer login should redirect to `/` (public homepage)
**Actual:** Customer login redirects to `/customer/catalog` (authenticated route)

**Counterexample:**
```
Failed asserting that two strings are equal.
--- Expected
+++ Actual
@@ @@
-'http://127.0.0.1:8000'
+'http://127.0.0.1:8000/customer/catalog'
```

**Root Cause:** 
- File: `app/Http/Controllers/Auth/AuthenticatedSessionController.php`
- Line: 34
- Code: `return redirect()->intended(route('customer.catalog.index', absolute: false));`
- Issue: Customers are redirected to an authenticated catalog route instead of the public homepage

---

### ❌ Test 3: Authenticated Customer Can Access Dashboard
**Status:** FAILED ⚠️
**Expected:** `/customer/dashboard` should render customer dashboard
**Actual:** Route returns 404 Not Found

**Counterexample:**
```
Expected response status code [200] but received 404.
```

**Root Cause:**
- File: `routes/web.php`
- Issue: No `/customer/dashboard` route exists
- Missing: CustomerDashboardController and dashboard view

---

### ❌ Test 4: Unauthenticated User Can Filter by Category
**Status:** FAILED ⚠️
**Expected:** `/category/{slug}` route should display filtered catalog publicly
**Actual:** Route returns 404 Not Found

**Counterexample:**
```
Expected response status code [200] but received 404.
```

**Root Cause:**
- File: `routes/web.php`
- Issue: No public `/category/{slug}` route exists
- Current: Category filtering only available at `/customer/catalog/category/{slug}` (requires auth)

---

### ❌ Test 5: Old Catalog Route is Deprecated
**Status:** FAILED ⚠️
**Expected:** `/customer/catalog` should either redirect to `/` or return 404
**Actual:** Route exists and redirects to login (protected by auth middleware)

**Counterexample:**
```
Expected old /customer/catalog route to either 404 or redirect to /, 
but got status 302 redirecting to: http://127.0.0.1:8000/login
```

**Root Cause:**
- File: `routes/web.php`
- Lines: 27-33 (catalog routes in authenticated customer middleware group)
- Issue: Catalog routes are behind authentication when they should be public

---

### ✅ Test 6: Admin Login Redirects to Admin Dashboard
**Status:** PASSED ✓
**Conclusion:** Admin login correctly redirects to `/admin/dashboard`
**Preservation:** This behavior must remain unchanged during the fix

---

## Summary of Bugs Confirmed

1. **Customer Login Redirect Bug:** Customers are redirected to `/customer/catalog` instead of `/` after login
2. **Missing Dashboard Route:** No `/customer/dashboard` route exists for authenticated customers
3. **Missing Public Category Filter:** No public `/category/{slug}` route for unauthenticated users
4. **Catalog Behind Authentication:** Catalog routes require authentication when they should be public

## Next Steps

1. ✅ Bug condition exploration test written and run on unfixed code
2. ⏭️ Write preservation property tests (Task 2)
3. ⏭️ Implement navigation structure fix (Tasks 3.1-3.7)
4. ⏭️ Re-run this same test - it should PASS after the fix is implemented
5. ⏭️ Verify preservation tests still pass (no regressions)

## Notes

- The test is EXPECTED to fail on unfixed code - this confirms the bugs exist
- After implementing the fix, this SAME test should pass
- The test encodes the expected behavior as specified in Requirements 2.1, 2.2, 2.3, 2.4
- Two tests pass (homepage products, admin login) showing preservation of some functionality
