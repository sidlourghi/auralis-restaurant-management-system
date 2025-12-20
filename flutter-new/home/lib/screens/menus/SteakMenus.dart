import 'package:flutter/material.dart';
import 'package:home/screens/mainscreen/checkout.dart';
import 'package:http/http.dart' as http;
import 'dart:convert';
import 'package:provider/provider.dart';
import 'package:home/screens/mainscreen/carte.dart';

class SteakMenuScreen extends StatefulWidget {
  const SteakMenuScreen({super.key});

  @override
  _SteakMenuScreenState createState() => _SteakMenuScreenState();
}

class _SteakMenuScreenState extends State<SteakMenuScreen> {
  List<dynamic> menuItems = [];
  bool isLoading = true;
  String errorMessage = '';

  @override
  void initState() {
    super.initState();
    fetchMenuItems();
  }

  String? imageurl(dynamic imageUrl) {
    try {
      if (imageUrl == null || imageUrl.toString().isEmpty) {
        print('Empty image URL, using placeholder');
        return null;
      }

      final url = imageUrl.toString();
      if (url.startsWith('http') || url.startsWith('assets')) {
        return url;
      }

      print('Invalid image URL format: $url');
      return null;
    } catch (e) {
      print('Image URL validation failed: $e');
      return null;
    }
  }

  Future<void> fetchMenuItems() async {
    setState(() {
      isLoading = true;
      errorMessage = '';
    });

    try {
      const String apiUrl =
          'http://192.168.1.5/php/dish.php?category=Steak';

      print('Making request to: $apiUrl');

      final response = await http
          .get(Uri.parse(apiUrl))
          .timeout(const Duration(seconds: 10));

      print('Response status: ${response.statusCode}');

      if (response.statusCode == 200) {
        try {
          final decodedData = json.decode(response.body);
          print('Parsed ${decodedData.length} menu items');
          final processedItems =
              decodedData.map<Map<String, dynamic>>((item) {
                return {
                  'name': item['name']?.toString() ?? 'Steak',
                  'price': item['price']?.toString() ?? '0.00',
                  'description':
                      item['description']?.toString() ??
                      item['category']?.toString() ??
                      'Premium cut steak cooked to perfection',
                  'image': item['image'] ?? item['imageUrl'] ?? item['photo'],
                };
              }).toList();

          setState(() {
            menuItems = processedItems;
            isLoading = false;
          });
        } catch (e) {
          print('JSON parsing failed: $e');
          setState(() {
            errorMessage = 'Failed to parse menu data';
            isLoading = false;
          });
        }
      } else {
        print('Server returned status: ${response.statusCode}');
        print('Response body: ${response.body}');

        setState(() {
          errorMessage = 'Failed to load menu. Please try again.';
          isLoading = false;
        });
      }
    } catch (e) {
      print('[ERROR] Connection error: $e');
      setState(() {
        errorMessage = 'Connection error. Please check your network.';
        isLoading = false;
      });
    }
  }

  void detailsdish(BuildContext context, Map<String, dynamic> item) {
    final instructionsController = TextEditingController();
    final validatedImageUrl = imageurl(item['image']);
    String? selectedDoneness = 'Medium Rare';

    showDialog(
      context: context,
      builder:
          (context) => StatefulBuilder(
            builder: (context, setState) {
              return AlertDialog(
                contentPadding: EdgeInsets.zero,
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(16),
                ),
                content: SingleChildScrollView(
                  child: Column(
                    mainAxisSize: MainAxisSize.min,
                    crossAxisAlignment: CrossAxisAlignment.stretch,
                    children: [
                      Container(
                        height: 180,
                        decoration: BoxDecoration(
                          color: Colors.brown.shade200,
                          borderRadius: const BorderRadius.only(
                            topLeft: Radius.circular(16),
                            topRight: Radius.circular(16),
                          ),
                          image:
                              validatedImageUrl != null
                                  ? DecorationImage(
                                    image: NetworkImage(validatedImageUrl),
                                    fit: BoxFit.cover,
                                    onError: (exception, stackTrace) {
                                      print(
                                        'Failed to load detail image: $exception',
                                      );
                                    },
                                  )
                                  : null,
                        ),
                        child:
                            validatedImageUrl == null
                                ? Center(
                                  child: Icon(
                                    Icons.restaurant,
                                    color: Colors.brown.shade800,
                                    size: 60,
                                  ),
                                )
                                : null,
                      ),
                      Padding(
                        padding: const EdgeInsets.all(16.0),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Row(
                              mainAxisAlignment: MainAxisAlignment.spaceBetween,
                              children: [
                                Expanded(
                                  child: Text(
                                    item['name'],
                                    style: const TextStyle(
                                      fontSize: 22,
                                      fontWeight: FontWeight.bold,
                                    ),
                                  ),
                                ),
                                Text(
                                  'DA${item['price']}',
                                  style: TextStyle(
                                    fontSize: 20,
                                    fontWeight: FontWeight.bold,
                                    color: Colors.brown.shade800,
                                  ),
                                ),
                              ],
                            ),
                            const SizedBox(height: 12),
                            Text(
                              item['description'],
                              style: TextStyle(
                                fontSize: 16,
                                color: Colors.grey.shade700,
                              ),
                            ),
                            const SizedBox(height: 16),
                            const Text(
                              'Special Instructions',
                              style: TextStyle(
                                fontSize: 16,
                                fontWeight: FontWeight.bold,
                              ),
                            ),
                            const SizedBox(height: 8),
                            TextField(
                              controller: instructionsController,
                              maxLines: 2,
                              decoration: InputDecoration(
                                hintText:
                                    'Any sauce preferences or side requests?',
                                border: OutlineInputBorder(
                                  borderRadius: BorderRadius.circular(8),
                                ),
                                filled: true,
                                fillColor: Colors.grey.shade100,
                              ),
                            ),
                            const SizedBox(height: 24),
                            SizedBox(
                              width: double.infinity,
                              height: 50,
                              child: ElevatedButton(
                                onPressed: () {
                                  try {
                                    final instructions =
                                        instructionsController.text;
                                    final cartModel = Provider.of<CartModel>(
                                      context,
                                      listen: false,
                                    );

                                    final cartItem = CartItem(
                                      name:
                                          '${item['name']} ($selectedDoneness)',
                                      price: 'DA${item['price']}',
                                      description: item['description'],
                                      imageUrl: validatedImageUrl,
                                      instructions:
                                          instructions.isNotEmpty
                                              ? '$instructions\nDoneness: $selectedDoneness'
                                              : 'Doneness: $selectedDoneness',
                                      id: null,
                                    );

                                    cartModel.addToCart(cartItem);

                                    ScaffoldMessenger.of(context).showSnackBar(
                                      SnackBar(
                                        content: Text(
                                          '${item['name']} added to cart',
                                        ),
                                        backgroundColor: Colors.brown.shade800,
                                      ),
                                    );
                                  } catch (e) {
                                    print('Failed to add to cart: $e');
                                    ScaffoldMessenger.of(context).showSnackBar(
                                      SnackBar(
                                        content: Text(
                                          'Could not add to cart: $e',
                                        ),
                                        backgroundColor: Colors.red,
                                      ),
                                    );
                                  }

                                  Navigator.of(context).pop();
                                },
                                style: ElevatedButton.styleFrom(
                                  backgroundColor: Colors.brown.shade800,
                                  foregroundColor: Colors.white,
                                  shape: RoundedRectangleBorder(
                                    borderRadius: BorderRadius.circular(8),
                                  ),
                                ),
                                child: const Text(
                                  'Add to Cart',
                                  style: TextStyle(fontSize: 18),
                                ),
                              ),
                            ),
                          ],
                        ),
                      ),
                    ],
                  ),
                ),
              );
            },
          ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Steak Menu'),
        backgroundColor: Colors.brown.shade800,
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh),
            onPressed: fetchMenuItems,
          ),
          IconButton(
            icon: const Icon(Icons.shopping_cart),
            onPressed: () {
                            Navigator.push(
                context,
                MaterialPageRoute(builder: (context) => const CartScreen()),
              );
            },
          ),
        ],
      ),
      body: Column(
        children: [
          Container(
            width: double.infinity,
            padding: const EdgeInsets.all(16.0),
            color: Colors.brown.shade50,
            child: const Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  'Juicy & Tender Steaks',
                  style: TextStyle(
                    fontSize: 22,
                    fontWeight: FontWeight.bold,
                    color: Colors.brown,
                  ),
                ),
                SizedBox(height: 8),
                Text(
                  'Our steaks are hand-cut, seasoned to perfection, and grilled to your desired doneness. Served with sides of your choice.',
                  style: TextStyle(fontSize: 16, color: Colors.black87),
                ),
              ],
            ),
          ),
          Expanded(
            child: Padding(
              padding: const EdgeInsets.all(16.0),
              child:
                  isLoading
                      ? Center(
                        child: CircularProgressIndicator(
                          color: Colors.brown.shade800,
                        ),
                      )
                      : errorMessage.isNotEmpty
                      ? Center(
                        child: Column(
                          mainAxisAlignment: MainAxisAlignment.center,
                          children: [
                            Text(
                              errorMessage,
                              style: const TextStyle(
                                color: Colors.red,
                                fontSize: 16,
                              ),
                            ),
                            const SizedBox(height: 16),
                            ElevatedButton(
                              onPressed: fetchMenuItems,
                              style: ElevatedButton.styleFrom(
                                backgroundColor: Colors.brown.shade800,
                                padding: const EdgeInsets.symmetric(
                                  horizontal: 24,
                                  vertical: 12,
                                ),
                              ),
                              child: const Text('Retry'),
                            ),
                          ],
                        ),
                      )
                      : menuItems.isEmpty
                      ? Center(
                        child: Column(
                          mainAxisAlignment: MainAxisAlignment.center,
                          children: [
                            const Text(
                              'No steaks available',
                              style: TextStyle(fontSize: 18),
                            ),
                            const SizedBox(height: 16),
                            ElevatedButton(
                              onPressed: fetchMenuItems,
                              style: ElevatedButton.styleFrom(
                                backgroundColor: Colors.brown.shade800,
                              ),
                              child: const Text('Refresh'),
                            ),
                          ],
                        ),
                      )
                      : GridView.count(
                        crossAxisCount: 2,
                        crossAxisSpacing: 12,
                        mainAxisSpacing: 12,
                        childAspectRatio: 0.75,
                        children:
                            menuItems.map<Widget>((item) {
                              final validatedImageUrl = imageurl(
                                item['image'],
                              );

                              return GestureDetector(
                                onTap: () => detailsdish(context, item),
                                child: Card(
                                  elevation: 4,
                                  shape: RoundedRectangleBorder(
                                    borderRadius: BorderRadius.circular(12),
                                  ),
                                  child: Column(
                                    crossAxisAlignment:
                                        CrossAxisAlignment.start,
                                    children: [
                                      Container(
                                        height: 140,
                                        decoration: BoxDecoration(
                                          color: Colors.brown.shade200,
                                          borderRadius: const BorderRadius.only(
                                            topLeft: Radius.circular(12),
                                            topRight: Radius.circular(12),
                                          ),
                                          image:
                                              validatedImageUrl != null
                                                  ? DecorationImage(
                                                    image: NetworkImage(
                                                      validatedImageUrl,
                                                    ),
                                                    fit: BoxFit.cover,
                                                    onError: (
                                                      exception,
                                                      stackTrace,
                                                    ) {
                                                      print(
                                                        'Failed to load image: $exception',
                                                      );
                                                    },
                                                  )
                                                  : null,
                                        ),
                                        child:
                                            validatedImageUrl == null
                                                ? Center(
                                                  child: Icon(
                                                    Icons.restaurant,
                                                    color:
                                                        Colors.brown.shade800,
                                                    size: 40,
                                                  ),
                                                )
                                                : null,
                                      ),
                                      Padding(
                                        padding: const EdgeInsets.all(12.0),
                                        child: Column(
                                          crossAxisAlignment:
                                              CrossAxisAlignment.start,
                                          children: [
                                            Text(
                                              item['name'],
                                              style: const TextStyle(
                                                fontWeight: FontWeight.bold,
                                                fontSize: 16,
                                              ),
                                              maxLines: 1,
                                              overflow: TextOverflow.ellipsis,
                                            ),
                                            const SizedBox(height: 8),
                                            Text(
                                              'DA${item['price']}',
                                              style: TextStyle(
                                                fontWeight: FontWeight.bold,
                                                fontSize: 16,
                                                color: Colors.brown.shade800,
                                              ),
                                            ),
                                          ],
                                        ),
                                      ),
                                    ],
                                  ),
                                ),
                              );
                            }).toList(),
                      ),
            ),
          ),
        ],
      ),
    );
  }
}
