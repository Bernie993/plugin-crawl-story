# 🚀 QUICK START - Category Template

## Upload 3 Files

```bash
# 1. Template
scp templates/taxonomy-category-story.php user@live.democode.site:/path/to/plugin/templates/

# 2. Stats Helper  
scp includes/class-stats-helper.php user@live.democode.site:/path/to/plugin/includes/

# 3. Plugin Core (updated)
scp includes/class-plugin.php user@live.democode.site:/path/to/plugin/includes/
```

## Set Permissions

```bash
ssh user@live.democode.site 'chmod 644 /path/to/plugin/{templates,includes}/*.php'
```

## Clear Cache

```bash
ssh user@live.democode.site 'cd /path/to/wp && wp cache flush'
```

## Test

```bash
curl -I https://live.democode.site/category-story/manga/
# Should return: HTTP/1.1 200 OK
```

## View in Browser

Open: `https://live.democode.site/category-story/manga/`

## ✅ Features

- ✅ Grid layout như trong ảnh
- ✅ Filter tabs (Top ngày/tuần/tháng)
- ✅ View tracking tự động
- ✅ Responsive mobile
- ✅ Dark theme
- ✅ Pagination

## 📋 Checklist

- [ ] 3 files uploaded
- [ ] Permissions = 644
- [ ] Cache cleared
- [ ] HTTP 200 response
- [ ] UI looks correct
- [ ] Filter tabs work
- [ ] Mobile responsive

## 🐛 Quick Debug

```bash
# Check template exists
ssh server 'ls -lh /path/to/plugin/templates/taxonomy-category-story.php'

# Check class loaded
ssh server 'cd /wp && wp eval "var_dump(class_exists(\"Crawl_Story_Stats_Helper\"));"'

# Check categories
ssh server 'cd /wp && wp term list category-story'

# Check stories
ssh server 'cd /wp && wp post list --post_type=story --posts_per_page=5'
```

## 📚 Full Docs

- `CATEGORY-IMPLEMENTATION-SUMMARY.md` - Complete documentation
- `CATEGORY-TEMPLATE-README.md` - Detailed guide
- `deploy-category-template.sh` - Step-by-step deploy
- `test-category-template.sh` - Test suite

---

**Need help?** Check the full docs above or review WordPress debug.log

