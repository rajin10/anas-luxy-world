# Flyer product image sources

The product photos are unbranded illustrative images downloaded from Unsplash and used under the
[Unsplash License](https://unsplash.com/license). They are not photographs of Ulia Bazar packaging.
Attribution is not required by that license.

| Product | Local files | Unsplash image IDs |
| --- | --- | --- |
| Honey | `ulia-honey-500g-main.jpg`, `ulia-honey-500g-gallery-1.jpg` | `photo-1587049352851-8d4e89133924`, `photo-1654515722385-c684c5331c04` |
| Ghee | `ulia-ghee-500g-main.jpg`, `ulia-ghee-500g-gallery-1.jpg` | `photo-1573812461383-e5f8b759d12e`, `photo-1600984177310-c86c8f8fa9c7` |
| Mustard oil | `ulia-mustard-oil-1l-main.jpg`, `ulia-mustard-oil-1l-gallery-1.jpg` | `photo-1474979266404-7eaacbcd87c5`, `photo-1610012063609-bb63f427f11c` |
| Date-palm jaggery | `ulia-date-jaggery-500g-main.jpg`, `ulia-date-jaggery-500g-gallery-1.jpg` | `photo-1775817590687-f1da5d70d9ad`, `photo-1641027101073-b24121f03687` |
| Turmeric powder | `ulia-turmeric-200g-main.jpg`, `ulia-turmeric-200g-gallery-1.jpg` | `photo-1768729340164-7d83fe18384d`, `photo-1615485500834-bc10199bc727` |
| Chili powder | `ulia-chili-200g-main.jpg`, `ulia-chili-200g-gallery-1.jpg` | `photo-1547332226-395d746d139a`, `photo-1625921133217-8d978f7872b8` |
| Chia seeds | `ulia-chia-200g-main.jpg`, `ulia-chia-200g-gallery-1.jpg` | `photo-1777631244336-52b8a1c20259`, `photo-1642497393633-a19e9231fb92` |

The seeded prices are approximate Bangladesh market references, not supplier quotes. Stock starts
at zero because no inventory counts were provided. This targeted seeder is intentionally not
included in `DatabaseSeeder`; run it explicitly after backing up a production database.

The ghee and honey landing pages are available at `/landing/ghee` and `/landing/honey`. Each
offers the approved 500 g and 1 kg prices as product variants. All four variant quantities start
at zero; both the page and order endpoint prevent checkout until actual inventory is entered.
