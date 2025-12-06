# 📋 Category Template Deployment Checklist

Date: _______________  
Deployed by: _______________  
Server: live.democode.site

---

## Pre-Deployment

- [ ] Đã review code trong các files
- [ ] Đã update thông tin server trong `complete-deploy.sh`
- [ ] Đã backup database (nếu cần)
- [ ] Đã thông báo team về deployment
- [ ] Có access SSH vào server
- [ ] Có quyền write vào plugin directory

---

## Deployment Steps

### 1. Backup
- [ ] Created backup directory on server
- [ ] Backed up existing taxonomy-category-story.php (if exists)
- [ ] Backed up existing class-stats-helper.php (if exists)
- [ ] Backed up existing class-plugin.php
- [ ] Noted backup location: ___________________________

### 2. File Upload
- [ ] Uploaded `templates/taxonomy-category-story.php`
- [ ] Uploaded `includes/class-stats-helper.php`
- [ ] Uploaded `includes/class-plugin.php`
- [ ] Verified file sizes match local files

### 3. Permissions
- [ ] Set 644 on taxonomy-category-story.php
- [ ] Set 644 on class-stats-helper.php
- [ ] Set 644 on class-plugin.php
- [ ] Verified ownership is correct

### 4. Cache & Cleanup
- [ ] Flushed WordPress cache
- [ ] Cleared browser cache
- [ ] Flushed rewrite rules (if needed)
- [ ] Cleared CDN cache (if applicable)

---

## Verification

### Technical Checks
- [ ] Template file exists on server
- [ ] Stats helper file exists on server
- [ ] Plugin file exists on server
- [ ] Crawl_Story_Stats_Helper class loads
- [ ] View tracking hooks registered
- [ ] No PHP errors in debug.log
- [ ] No JavaScript errors in console

### Functional Checks
- [ ] Category page loads (HTTP 200)
- [ ] Stories display in grid layout
- [ ] Featured images load correctly
- [ ] View counts display
- [ ] Comment counts display
- [ ] Chapter info displays
- [ ] Time "ago" displays correctly
- [ ] Category labels display

### UI Checks
- [ ] Dark theme applied correctly
- [ ] Grid spacing looks right
- [ ] Card hover effects work
- [ ] Typography matches design
- [ ] Colors match reference
- [ ] Icons display (👁️ 💬)

### Filter Tabs
- [ ] "Top ngày" tab displays
- [ ] "Top tuần" tab displays
- [ ] "Top tháng" tab displays
- [ ] Active state shows on default tab
- [ ] Clicking tab changes active state
- [ ] Clicking tab filters results
- [ ] URL updates with ?filter parameter

### Pagination
- [ ] Pagination shows when needed
- [ ] "Trước" button works
- [ ] "Sau" button works
- [ ] Page numbers work
- [ ] Current page highlighted
- [ ] Pagination hidden when not needed

### Responsive Design
- [ ] Desktop view (>1400px) looks good
- [ ] Tablet view (768-1399px) looks good
- [ ] Mobile view (<768px) looks good
- [ ] Grid columns adjust properly
- [ ] Text sizes adjust properly
- [ ] Touch targets are adequate on mobile
- [ ] Filter tabs scroll on mobile

### Performance
- [ ] Page loads in < 3 seconds
- [ ] Images lazy load
- [ ] No blocking resources
- [ ] Database queries < 20 per page
- [ ] Memory usage < 64MB

---

## Test URLs

Test the following URLs and note results:

1. Category: _____________________
   URL: https://live.democode.site/category-story/__________/
   Result: [ ] ✓ Pass  [ ] ✗ Fail
   Notes: _________________________________________________

2. Category: _____________________
   URL: https://live.democode.site/category-story/__________/
   Result: [ ] ✓ Pass  [ ] ✗ Fail
   Notes: _________________________________________________

3. Category: _____________________
   URL: https://live.democode.site/category-story/__________/
   Result: [ ] ✓ Pass  [ ] ✗ Fail
   Notes: _________________________________________________

---

## Filter Testing

For each category tested above:

### Top ngày
- [ ] URL updates to ?filter=all
- [ ] Stories reorder by daily views
- [ ] Active tab changes correctly

### Top tuần
- [ ] URL updates to ?filter=week
- [ ] Stories reorder by weekly views
- [ ] Active tab changes correctly

### Top tháng
- [ ] URL updates to ?filter=month
- [ ] Stories reorder by monthly views
- [ ] Active tab changes correctly

---

## View Tracking Testing

- [ ] Visited a story page
- [ ] View count incremented in database
- [ ] Daily view count incremented
- [ ] Weekly view count incremented
- [ ] Monthly view count incremented

Verify with:
```bash
wp post meta list [POST_ID] --keys=_story_views*
```

Results: _______________________________________________

---

## Browser Testing

### Desktop
- [ ] Chrome (latest)
- [ ] Firefox (latest)
- [ ] Safari (latest)
- [ ] Edge (latest)

### Mobile
- [ ] iOS Safari
- [ ] Android Chrome
- [ ] Mobile Firefox

---

## Issues Found

| Issue | Severity | Status | Notes |
|-------|----------|--------|-------|
|       | H/M/L    | Open/Fixed |       |
|       | H/M/L    | Open/Fixed |       |
|       | H/M/L    | Open/Fixed |       |
|       | H/M/L    | Open/Fixed |       |

---

## Rollback Plan

If critical issues found:

1. [ ] Stop accepting new requests
2. [ ] Copy backup files back:
   ```bash
   cp [BACKUP_PATH]/taxonomy-category-story.php [PLUGIN_PATH]/templates/
   cp [BACKUP_PATH]/class-stats-helper.php [PLUGIN_PATH]/includes/
   cp [BACKUP_PATH]/class-plugin.php [PLUGIN_PATH]/includes/
   ```
3. [ ] Clear cache again
4. [ ] Verify rollback successful
5. [ ] Document issues for fix

---

## Sign-off

### Developer
- [ ] All features implemented correctly
- [ ] All tests passed
- [ ] Documentation updated
- [ ] No known critical issues

Signature: _________________  Date: _______________

### QA
- [ ] Functional testing completed
- [ ] UI/UX testing completed
- [ ] Browser testing completed
- [ ] Mobile testing completed
- [ ] Performance acceptable

Signature: _________________  Date: _______________

### Deployment Lead
- [ ] Deployment successful
- [ ] Verification completed
- [ ] Documentation delivered
- [ ] Team notified

Signature: _________________  Date: _______________

---

## Post-Deployment

- [ ] Monitored error logs for 1 hour
- [ ] Monitored user feedback
- [ ] Updated documentation if needed
- [ ] Shared results with team
- [ ] Scheduled follow-up review

---

## Notes

Additional observations, feedback, or recommendations:

___________________________________________________________________________

___________________________________________________________________________

___________________________________________________________________________

___________________________________________________________________________

---

**Status**: [ ] In Progress  [ ] Completed  [ ] Rolled Back  
**Final Result**: [ ] Success  [ ] Partial Success  [ ] Failed  
**Date Completed**: _______________

