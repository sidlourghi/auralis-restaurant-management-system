import 'package:flutter/material.dart';
import 'package:home/screens/mainscreen/checkout.dart';
import 'package:http/http.dart' as http;
import 'dart:convert';
import 'package:provider/provider.dart';
import 'package:home/screens/mainscreen/carte.dart';

class Comboxscreen extends StatefulWidget {
  const Comboxscreen({super.key});

  @override
  _ComboxscreenState createState() => _ComboxscreenState();
}

class _ComboxscreenState extends State<Comboxscreen> {
  List<dynamic> menuItems = [];
  bool isLoading = true;
  String errorMessage = '';

  @override
  void initState() {
    super.initState();
    fetchMenuItems();
  }

  String? validateimage(dynamic imageUrl) {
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
      const String apiUrl = 'http://192.168.1.5/php/dish.php?category=combo';
      final response = await http
          .get(Uri.parse(apiUrl))
          .timeout(const Duration(seconds: 10));

      if (response.statusCode == 200) {
        try {
          final decodedData = json.decode(response.body);
          final processedItems =
              decodedData.map<Map<String, dynamic>>((item) {
                return {
                  'name': item['name']?.toString() ?? 'Unnamed Beverage',
                  'price': item['price']?.toString() ?? '0.00',
                  'description':
                      item['description']?.toString() ??
                      item['category']?.toString() ??
                      'Perfect collection',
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
        setState(() {
          errorMessage = 'Failed to load menu. Please try again.';
          isLoading = false;
        });
      }
    } catch (e) {
      setState(() {
        errorMessage = 'Connection error. Please check your network.';
        isLoading = false;
      });
    }
  }

  void showdetails(BuildContext context, Map<String, dynamic> item) {
    final instructionsController = TextEditingController();
    final validatedImageUrl = validateimage(item['image']);

    showDialog(
      context: context,
      builder:
          (context) => AlertDialog(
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
                      color: Colors.blue.shade200,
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
                                Icons.local_drink,
                                color: Colors.blue.shade800,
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
                                color: Colors.blue.shade800,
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
                        const SizedBox(height: 24),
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
                          maxLines: 3,
                          decoration: InputDecoration(
                            hintText: 'Any special requests?',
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
                                  name: item['name'],
                                  price: 'DA${item['price']}',
                                  description: item['description'],
                                  imageUrl: validatedImageUrl,
                                  instructions:
                                      instructions.isNotEmpty
                                          ? instructions
                                          : null,
                                  id: null,
                                );

                                cartModel.addToCart(cartItem);

                                ScaffoldMessenger.of(context).showSnackBar(
                                  SnackBar(
                                    content: Text(
                                      '${item['name']} added to cart',
                                    ),
                                    backgroundColor: Colors.blue.shade800,
                                  ),
                                );
                              } catch (e) {
                                print('Failed to add to cart: $e');
                                ScaffoldMessenger.of(context).showSnackBar(
                                  SnackBar(
                                    content: Text('Could not add to cart: $e'),
                                    backgroundColor: Colors.red,
                                  ),
                                );
                              }

                              Navigator.of(context).pop();
                            },
                            style: ElevatedButton.styleFrom(
                              backgroundColor: Colors.blue.shade800,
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
          ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Combox'),
        backgroundColor: const Color.fromARGB(255, 255, 25, 25),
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
            color: const Color.fromARGB(255, 251, 187, 187),
            child: const Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  'Perfect collection',
                  style: TextStyle(
                    fontSize: 22,
                    fontWeight: FontWeight.bold,
                    color: Colors.blue,
                  ),
                ),
                SizedBox(height: 8),
                Text(
                  'Feeling board from the ordering the usal?, wants to try something new for a regular price?, you are in the perfect category .',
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
                          color: Colors.blue.shade800,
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
                                backgroundColor: Colors.blue.shade800,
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
                              'No offers available',
                              style: TextStyle(fontSize: 18),
                            ),
                            const SizedBox(height: 16),
                            ElevatedButton(
                              onPressed: fetchMenuItems,
                              style: ElevatedButton.styleFrom(
                                backgroundColor: Colors.blue.shade800,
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
                              final validatedImageUrl = validateimage(
                                item['image'],
                              );

                              return GestureDetector(
                                onTap: () => showdetails(context, item),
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
                                          color: Colors.blue.shade200,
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
                                                    Icons.local_drink,
                                                    color: Colors.blue.shade800,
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
                                                color: Colors.blue.shade800,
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
