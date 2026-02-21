<?php
include_once "includes/layout.php";

// if customer changes the product status
if(isset($_POST['chg-stats'])){
    $product_id = $_POST['product_id'];
    $status = $_POST['status'];
    $cng_query = $conn->query("UPDATE `tbl_products` SET `status` = '$status' WHERE `id` = '$product_id'");
}

$sql2 = "SELECT * FROM `tbl_products` WHERE `comp_id` = '$comp_id'";
$result_sql2 = mysqli_query($conn, $sql2);

?>
<div class=" heading">
    <h3 class="text-danger p-2">Product & Services</h3>
    <button type="submit" class="btn btn-sm btn-outline-secondary m-2" id="add_product">Add New Product</button>
</div>

<table class="product-table">
    <tr>
        <td>
            <div name="details" class="container">
                <div class="row">
                    <div class="detail1 p-0">
                        <table class="table table-striped table-hover ">
                            <thead class="table-danger">
                                <th>S No.</th>
                                <th>Product Image</th>
                                <th>Product Name</th>
                                <th>Status</th>
                                <th>Change Status</th>
                                <th>Delete</th>
                            </thead>
                            <?php
                       $sno = 1;
                       while ($row_sql2 = mysqli_fetch_assoc($result_sql2)) {
                           $status = $row_sql2['status'];
                           if($status == "Active"){
                               $cng = "Inactive";
                           } else {
                               $cng = "Active";
                           }
                           ?>
                            <div class="col-md-3">
                                <form action="#" method="post" enctype="multipart/form-data">
                                    <input type="hidden" name="product_id" value="<?= $row_sql2['id'] ?>">
                                    <input type="hidden" name="status" value="<?=$cng ?>">
                                    <tr>
                                        <td><?=$sno?></td>
                                        <td>
                                            <div>
                                                <img class="img-fluid img-size m-2"
                                                    src="../uploaded_files/<?php echo $row_sql2['image_name'];?>"
                                                    alt="">
                                            </div>
                                        </td>
                                        <td>
                                            <?= $row_sql2['name']; ?>
                                        </td>
                                        <td>
                                            <p>Current status: <?=$status ?></p>
                                        </td>
                                        <td>
                                        <button type="submit" name="chg-stats"
                                                    class="btn btn-outline-<?php echo ($cng == "Active") ? "success" : "danger"?> m-2">Mark
                                                    <?=$cng ?></button>
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-evenly">
                                                
                                                <button type="submit" class="btn btn-outline-danger m-2"
                                                    name="delete_product">Delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                </form>
                            </div>
                            <?php 
                       ++$sno;
                       }
                        ?>
                        </table>
                    </div>
                </div>
            </div>
        </td>
    </tr>
    <br>
</table>
<br>
<hr>
<table>
    <tr>
        <td>
            <h3 class="text-danger">Add New Products</h3>
        </td>
    </tr>
</table>
<form action="#" method="post" enctype="multipart/form-data" id="addNewProduct">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3 ">
                    <label for="exampleInputEmail1" class="form-label">Product Name</label>
                    <input type="text" class="form-control col-md-5" name="name_of_prod" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Product Imag</label>
                    <input type="file" class="form-control col-md-5" id="exampleInputPassword1" name="image">
                </div>
            </div>
        </div>
        <div class="row">

            <div class="col-md-6">
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Category</label>
                    <select class="form-select" name="cat" id="cat">
                        <option value="361">Agricultural commodity</option>
                        <option value="374">Electrical & Home Appliances</option>
                        <option value="387">Apparel & Fashion</option>
                        <option value="400">Industrial Machinery & Supplies</option>
                        <option value="413">Home Furnishings & Furnitures</option>
                        <option value="426">Health-Beauty Care</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <label for="exampleInputPassword1" class="form-label">Sub-Category</label>
                <select class="form-select" name="sub-cat" id="sub-cat">
                    <!-- options will be generated dynamically  -->
                </select>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3 ">
                    <label for="exampleInputEmail1" class="form-label">Discription</label>
                    <textarea class="form-control" name="discription" id="discription" rows="3"></textarea>
                </div>
            </div>
        </div>
        <button type="submit" class="btn btn-primary" name="addnewpro">Submit</button>
    </div>
</form>
<br>
</div>
</div>
</div>
<script>
const addProduct = document.querySelector('#add_product');
addProduct.addEventListener("Click", () => {
    window.scrollTo(0, document.body.scrollHeight);
});



const cat = document.querySelector('#cat'),
    subCat = document.querySelector('#sub-cat'),
    subCategories = {
        '361': [{
                value: '362',
                text: 'Agricultural Fibers'
            },
            {
                value: '363',
                text: 'Agricultural Seeds'
            },
            {
                value: '364',
                text: 'Fertilizers & Soil Additives'
            },
            {
                value: '365',
                text: 'Food Grains'
            },
            {
                value: '366',
                text: 'Poultry, Farming Animal Feed & Bird Food'
            },
            {
                value: '367',
                text: 'Starch, Husk & Agro Waste'
            },
            {
                value: '368',
                text: 'Organic & Fresh Fruits'
            },
            {
                value: '369',
                text: 'Vegetables'
            },
            {
                value: '370',
                text: 'Fresh Flowers, Nursery Plants & Trees'
            },
            {
                value: '371',
                text: 'Farming Tools, Equipment & Machines'
            },
            {
                value: '372',
                text: 'Horticulture & Garden Tools'
            },
            {
                value: '373',
                text: 'Irrigation & Watering Supplies'
            }
        ],
        '374': [{
                value: '375',
                text: 'Electrical Components'
            },
            {
                value: '376',
                text: 'Air Conditioning & Heating Equipment'
            },
            {
                value: '377',
                text: 'Consumer Electronics'
            },
            {
                value: '378',
                text: 'Cable and Wire'
            },
            {
                value: '379',
                text: 'Electrical Components'
            },
            {
                value: '380',
                text: 'Inverters, Converters & Power Supplies'
            },
            {
                value: '381',
                text: 'Switches, Sockets & Relays'
            },
            {
                value: '382',
                text: 'Transformers & Inductors'
            },
            {
                value: '383',
                text: 'Water Coolers'
            },
            {
                value: '384',
                text: 'Candle Stand Holders'
            },
            {
                value: '385',
                text: 'Disposable Crockery Cutlery'
            },
            {
                value: '386',
                text: 'Towels and Handkerchieves'
            }
        ],
        387: [{
                value: '388',
                text: 'Fashion Garments'
            },
            {
                value: '389',
                text: 'Party Wear & Wedding Dresses'
            },
            {
                value: '390',
                text: 'Undergarments & Nightwear'
            },
            {
                value: '391',
                text: 'Neckties & Tie Accessories'
            },
            {
                value: '392',
                text: 'Winter Clothing'
            },
            {
                value: '393',
                text: 'Leather Bags & Handbags'
            },
            {
                value: '394',
                text: 'Men, Women & Kids Footwear'
            },
            {
                value: '395',
                text: 'Watch & Accessories'
            },
            {
                value: '396',
                text: 'Artificial Jewellery'
            },
            {
                value: '397',
                text: 'Suitcase, Briefcases & Bags'
            },
            {
                value: '398',
                text: 'Women Clothing & Accessories'
            },
            {
                value: '399',
                text: 'Animal Clothing & Accessories'
            }
        ],
        400: [{
                value: '401',
                text: 'Agricultural Machines & Plant'
            },
            {
                value: '402',
                text: 'Aluminium , Brass, Bronze Pipes'
            },
            {
                value: '403',
                text: 'Bakery & Dairy Machinery'
            },
            {
                value: '404',
                text: 'Chemical Plants & Machinery'
            },
            {
                value: '405',
                text: 'Industrial & Safety Clothing'
            },
            {
                value: '406',
                text: 'Industrial Pipe & Tube Fittings'
            },
            {
                value: '407',
                text: 'Food Processing Machines'
            },
            {
                value: '408',
                text: 'Packaging Machinery'
            },
            {
                value: '409',
                text: 'Nuts, Bolts, Screws & Fasteners'
            },
            {
                value: '410',
                text: 'CNC Machinery'
            },
            {
                value: '411',
                text: 'Cutting Machines'
            },
            {
                value: '412',
                text: 'Textile Machinery'
            }
        ],
        413: [{
                value: '414',
                text: 'Antique Furniture'
            },
            {
                value: '415',
                text: 'Kitcher Furniture'
            },
            {
                value: '416',
                text: 'Office Furniture'
            },
            {
                value: '417',
                text: 'Furniture Racks & Shelves'
            },
            {
                value: '418',
                text: 'Marble Furniture'
            },
            {
                value: '419',
                text: 'Plastic Furniture'
            },
            {
                value: '420',
                text: 'Carpets, Durries & Mats'
            },
            {
                value: '421',
                text: 'Home Furnishings & Decor'
            },
            {
                value: '422',
                text: 'Mattress'
            },
            {
                value: '423',
                text: 'Curtains'
            },
            {
                value: '424',
                text: 'Household Items'
            },
            {
                value: '425',
                text: 'Pillows & Comforters'
            },
        ],
        426: [{
                value: '427',
                text: 'Medical Equipment'
            },
            {
                value: '428',
                text: 'Cosmetic & Makeup Products'
            },
            {
                value: '429',
                text: 'Essential Oils'
            },
            {
                value: '430',
                text: 'Body Care Products'
            },
            {
                value: '431',
                text: 'Fitness Equipment'
            },
            {
                value: '432',
                text: 'Hair Care Products'
            },
            {
                value: '433',
                text: 'Medical, Surgical Clothing & PPE Kit'
            },
            {
                value: '434',
                text: 'Pharmaceutical Machinery'
            },
            {
                value: '435',
                text: 'Orthopedic Equipment & Supplies'
            },
            {
                value: '436',
                text: 'Oral Care Products'
            },
            {
                value: '437',
                text: 'Optical Components & Optics'
            },
            {
                value: '438',
                text: 'Baby Care Products'
            }
        ]
    }

function populateSubCategories(categoryId) {
    // Clear existing options
    subCat.innerHTML = '';

    // Retrieve sub-categories for the selected category
    const options = subCategories[categoryId] || [];

    // Create and append new options
    options.forEach(option => {
        const opt = document.createElement('option');
        opt.value = option.value;
        opt.textContent = option.text;
        subCat.appendChild(opt);
    });
}

// Initial population based on default selected category
populateSubCategories(cat.value);

// Event listener to populate sub-categories on change of category
cat.addEventListener('change', () => {
    populateSubCategories(cat.value);
});


    document.title = "Product & Services";

    const listUl = document.querySelector('.side-nav-ul');
    const allLinks = listUl.querySelectorAll('a');

    allLinks.forEach(link=> {
        console.log(link.innerHTML);
        if(link.innerHTML == "Product &amp; Services"){
            link.classList.add('active');
        }
    })
</script>
<?php
 include 'includes/footer.php';
?>