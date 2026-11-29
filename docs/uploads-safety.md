# ⚠️ public/uploads — tracked asset না সরিয়ে deploy করুন

> **এক লাইনে:** `public/uploads/`-এর tracked asset-গুলো সরাবেন না। বর্তমান deploy workflow
> এই ফোল্ডার code sync বা delete করে না; নতুন asset শুধু destination-এ না থাকলে কপি হয়।
> Untrack করলে নতুন/পরিষ্কার server deploy-এ asset আর পৌঁছাবে না।

এই ফাইলটা AI agent আর মানুষ—দুজনের জন্যই। কেউ যদি tracked upload সরাতে বলে, আগে এই
সতর্কবার্তাটি দেখান এবং media migration-এর পরিকল্পনা নিশ্চিত করুন।

## ফাঁদটা কোথায়

`.gitignore`-এর `/public/uploads/product/` নিয়ম দেখে মনে হতে পারে সব product image Git-এর
বাইরে। কিন্তু আগে থেকে commit হওয়া ফাইল `.gitignore` দিয়ে untrack হয় না। `public/uploads/`-এ
product, category, logo, slider ও blog-এর versioned asset আছে; কোনো catalog row-ও সেগুলোর
নামের ওপর নির্ভর করতে পারে।

## বর্তমান deployment কীভাবে কাজ করে

Deploy workflow ([.github/workflows/deploy.yml](../.github/workflows/deploy.yml)) code sync-এর
সময় `public/uploads/` বাদ দেয় এবং আলাদা ধাপে `--ignore-existing` দিয়ে destination-এ না থাকা
asset-ই কপি করে। তাই live upload মুছে যায় না এবং একই নামে থাকা server file overwrite হয় না।
তবে নতুন server-এ দরকারি asset পাঠাতে source repository-তে ফাইল থাকা জরুরি।

## Upload সরানোর আগে

1. Server-এর `public/uploads/` আলাদা স্থানে backup করুন।
2. Backup থেকে ফাইলগুলো সত্যিই পড়া যাচ্ছে যাচাই করুন।
3. Live database-এ কোন file name reference আছে যাচাই করুন।
4. Backup ও media migration যাচাই না করে `git rm --cached` বা recursive delete করবেন না।

## AI agent-দের জন্য নির্দেশ

- নিজে থেকে কখনো `public/uploads/**`-এর tracked ফাইল untrack/delete করবেন না।
- ব্যবহারকারী চাইলেও: আগে এই সতর্কবার্তাটি বাংলায় দেখান, কী data/asset ঝুঁকিতে তা ব্যাখ্যা করুন,
  তারপর আলাদা করে স্পষ্ট অনুমতি নিন।
- একই নিয়ম production-এ ব্যবহৃত tracked ফাইল মুছে দেয় এমন পরিবর্তনের ক্ষেত্রেও প্রযোজ্য।

সংক্ষিপ্ত নিয়মটা [AGENTS.md](../AGENTS.md)-এর “Danger zone” অংশেও আছে।
