# Refactor Status Dropdown ✅ COMPLETED

## Plan Breakdown
✅ **Step 1:** Created `includes/status_helper.php` with `$status_options` array and `renderStatusSelect()` function.

✅ **Step 2:** Updated `/admin/aspirasi.php` - added require + replaced select with `renderStatusSelect('status', $rh['status'], 'form-select', false, true)`.

✅ **Step 3:** Updated `views/admin/aspirasi_fixed.php` - added require + replaced with `renderStatusSelect('status', $rh['status'], 'form-control mb-2')`.

✅ **Step 4:** Updated `views/admin/aspirasi_new.php` - added require + replaced with `renderStatusSelect('status', $rh['status'], 'form-select status-priority', true, true)`.

✅ **Step 5:** Fixed path issue - changed `../includes/` → `__DIR__ . '/../../includes/status_helper.php'` for absolute resolution from views/admin/. All pages now load without errors.

✅ **Step 6:** Task complete.

**Files changed:**
- New: `includes/status_helper.php`
- Updated: `views/admin/aspirasi.php`, `views/admin/aspirasi_fixed.php`, `views/admin/aspirasi_new.php`

**Usage:** Dropdown now configurable via array. Consistent selected logic (NULL→Menunggu). Supports emoji/plain + icon wrapper.

**Status:** 6/6 completed 🎉

