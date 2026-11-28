[![Latest Stable Version](https://poser.okvpn.org/julio101290/boilerplatesells/v/stable)](https://packagist.org/packages/julio101290/boilerplatesells) [![Total Downloads](https://poser.okvpn.org/julio101290/boilerplatesells/downloads)](https://packagist.org/packages/julio101290/boilerplatesells) [![Latest Unstable Version](https://poser.okvpn.org/julio101290/boilerplatesells/v/unstable)](https://packagist.org/packages/julio101290/boilerplatesells) [![License](https://poser.okvpn.org/julio101290/boilerplatesells/license)](https://packagist.org/packages/julio101290/boilerplatesells)

![CodeIgniter 4 Boilerplate Sells](https://github.com/user-attachments/assets/46922fa5-3856-4da3-90a7-9dccaf6db06e)

# CodeIgniter 4 Boilerplate Sells

**CodeIgniter 4 Boilerplate Sells** is a complete **Sales, Billing & Commercial Field CRM** library for CodeIgniter 4. Beyond generating sales records, credit notes, cash register audits, and printable PDF documents for clients, it provides an integrated suite for **prospecting, customer conversion, project tracking, GPS-verified field visits, competitor intelligence, and executive analytics** with multi-company and branch-level access control.

---

## Key Features

### Sales & Operations
- **Sales & PDF Generation**: Create and manage sales with printable PDF formats ready to share with clients.
- **Credit Notes & Payments**: Manage credit notes (*Notas de Crédito*), payment receipts (*Complementos de Pago*), and cash register counts (*Arqueo de Caja*).
- **Sales Reports**: Dedicated reporting views with flexible filtering and DataTables support.

### Commercial Field CRM
- **Prospects & Customer Conversion (`admin/prospects`)**:
  - Capture prospects scoped strictly to each user's authorized branches (`BranchofficesModel` / `UsuariosSucursalModel`).
  - Categorize by **Market Segmentation** and **Sales Channel**, store contact and purchasing info, and capture GPS coordinates.
  - Convert prospects directly into customers in `julio101290/boilerplatecustumers` (`CustumersModel`) with full fiscal fields and automatic linking.
  - Export filtered prospects to UTF-8 CSV.
- **Projects & Field Visits (`admin/visits`)**:
  - Attach multiple projects (potential m³, potential blocks, GPS coordinates, and image galleries) to prospects and customers.
  - Log *Follow-up* or *Supply* visits with photos, automatic distance-to-project calculation (km), proximity color indicators, interactive Leaflet maps, and doughnut charts by visit type, status, and sales rep.
- **Competitor Intelligence**:
  - **Competitor Companies (`admin/competitor-companies`)**: Branch-grouped, paginated directory with automatic product and item counters plus quick-add from prospect details.
  - **Competitor Product Records (`admin/competitor-records`)**: Track competitor pricing, unit details, internal offers, and attach invoice/quote images or PDFs with zoomable previews.
- **Executive Dashboard (`admin/prospects/dashboard`)**: Annual KPIs, monthly breakdown table, and 6 interactive Chart.js graphs filtered by branch and year.

### Catalogs, Security & Audit Trail
- **Commercial Catalogs**: Full CRUD modules for **Market Segmentations** (`admin/market-segmentations`), **Sales Channels** (`admin/sales-channels`), and **Competitor Products** (`admin/competitor-products`).
- **Readable Per-Record Audit Log**: Powered by `boilerplatelog`, recording field-by-field changes (*old value → new value*) with resolved company/branch/product names and interactive user profile hover cards (photo, email, status).
- **Role-Based Permissions**: Standard sales reps see only their own records; supervisors with `-view-all-permission` can monitor all reps within their assigned branches.
- **Bilingual Support**: Complete language files included in **English (`en`)** and **Spanish (`es`)**.

---

## Requirements

- PHP 8.1+ & CodeIgniter 4.x
- `phpcfdi/sat-catalogos`
- `hermawan/codeigniter4-datatables`
- `julio101290/boilerplatelog`
- `julio101290/boilerplatecompanies`
- `julio101290/boilerplatebranchoffice`
- `julio101290/boilerplatecustumers`
- `julio101290/boilerplatestorages`
- `julio101290/boilerplatetypesmovement`
- `julio101290/boilerplatequotes`
- `julio101290/boilerplatecomprobanterd`

---

## Installation

### 1. Install packages via Composer

```bash
composer require phpcfdi/sat-catalogos
composer require hermawan/codeigniter4-datatables
composer require julio101290/boilerplatelog
composer require julio101290/boilerplatecompanies
composer require julio101290/boilerplatebranchoffice
composer require julio101290/boilerplatecustumers
composer require julio101290/boilerplatestorages
composer require julio101290/boilerplatetypesmovement
composer require julio101290/boilerplatequotes
composer require julio101290/boilerplatecomprobanterd
composer require julio101290/boilerplatesells
```

### 2. Run installation commands, migrations, and seeders

```bash
php spark boilerplatecompanies:installcompaniescrud
php spark boilerplatelog:installlog
php spark boilerplatestorages:installstorages
php spark boilerplatetypesmovement:installtypesmovement
php spark boilerplatequotes:installquotes
php spark boilerplatecomprobanterd:installcomprobanterd
php spark boilerplatequotes:installsells
```

To apply all CRM migrations and seed permissions and menu entries automatically:

```bash
php spark migrate --all
php spark db:seed "julio101290\boilerplatesells\Database\Seeds\BoilerplateSells"
```

### 3. Storage & Geolocation Notes
- Ensure `public/uploads/prospects/` is writable by the web server to store project photos, visit images, and competitor invoice attachments.
- Browser GPS capture (`navigator.geolocation`) requires **HTTPS** in production environments.

---

## Permissions Reference

| Permission | Scope |
| :--- | :--- |
| `sells-permission` | Access sales list and PDF generation |
| `listaNotaCredito-permission` | Access credit notes list |
| `market-segmentations-permission` | Manage market segmentations catalog |
| `sales-channels-permission` | Manage sales channels catalog |
| `competitor-products-permission` | Manage competitor products catalog |
| `competitor-companies-permission` | Manage competitor companies by branch |
| `prospects-permission` | Manage own prospects, projects, visits, and customer conversion |
| `prospects-view-all-permission` | View all prospects across assigned branches and filter by seller |
| `prospects-dashboard-permission` | Access the commercial prospects dashboard |
| `visits-permission` | View own field visits |
| `visits-view-all-permission` | View field visits for all sellers in assigned branches |
| `competitor-records-permission` | Manage own competitor product/invoice records |
| `competitor-records-view-all-permission` | View competitor records across all sellers in assigned branches |

---

## Menu Configuration

Running the `BoilerplateSells` seeder automatically registers the **Sales (Ventas)** menu items without duplicating existing entries. You can also configure or customize menu entries manually as shown below:

### Sales Menu Example
![Sales Menu Example](https://github.com/user-attachments/assets/f949cad0-1797-488b-a80f-4181e099aed5)

### Sales Report Menu Example
![Sales Report Menu Example](https://github.com/user-attachments/assets/3a1e7049-5dde-4430-bbd4-5554d1de00d6)

---

## Screenshots

![Screenshot 1](https://github.com/user-attachments/assets/61194714-d424-4822-9aea-1202cca20bf0)

![Screenshot 2](https://github.com/user-attachments/assets/2f17f8ac-737f-42d6-8b4f-88219227586e)

![Screenshot 3](https://github.com/user-attachments/assets/470bd5a4-47ea-4d35-954c-9e420de2f798)

![Screenshot 4](https://github.com/user-attachments/assets/3947c14b-0f50-4477-9233-06b03f841904)

![Screenshot 5](https://github.com/user-attachments/assets/7c268468-1766-40b8-acaf-eea5900b8769)

![Screenshot 6](https://github.com/user-attachments/assets/acf52c06-bffd-42ef-b032-ca060085d884)

![Screenshot 7](https://github.com/user-attachments/assets/f2d47409-8c84-42bc-b9f2-4f89c269bd45)

![Screenshot 8](https://github.com/user-attachments/assets/d67feef3-cb05-4364-8ef1-74c328a1250c)

---

## Usage

Inspect `src/Config/Routes.php`, `src/Controllers/`, `src/Models/`, and `src/Views/` for full routing, controller endpoints, and view integrations. Happy coding!

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on recent changes.

## Contributing

Contributions, issues, and pull requests are very welcome.

## License

This package is open-source software distributed under the terms of the [MIT License](LICENSE.md).

---

Developed by **Julio Cesar Leyva Rodriguez** — [Cesar Systems](https://cesarsystems.com.mx/) · [GitHub](https://github.com/julio101290) · [YouTube](https://www.youtube.com/@cesarsystems) · [Telegram](https://t.me/CesarSystems) · [Patreon](https://www.patreon.com/cesarsystems)