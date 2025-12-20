import 'dart:convert';
import 'package:flutter/material.dart';
import 'package:home/screens/sidescreens/addcards.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:google_maps_flutter/google_maps_flutter.dart';
import 'package:home/screens/mainscreen/carte.dart';
import 'package:home/screens/mainscreen/maps.dart';
import 'package:http/http.dart' as http;
import 'package:provider/provider.dart';

class CartScreen extends StatefulWidget {
  const CartScreen({super.key});

  @override
  _CartScreenState createState() => _CartScreenState();
}

class _CartScreenState extends State<CartScreen> {
  LatLng? deliverylocation;
  String selectedadress = 'No location selected';
  bool cashondelivery = true;
  List<String> savedcards = [];
  String? chosencard;

  @override
  void initState() {
    super.initState();
    getsavedcards();
  }

  Future<void> getsavedcards() async {
    final prefs = await SharedPreferences.getInstance();
    setState(() {
      savedcards = prefs.getStringList('saved_cards_list') ?? [];
    });
  }

  Future<void> pickdeliveryloc() async {
    final result = await Navigator.push(
      context,
      MaterialPageRoute(builder: (context) => const LocationScreen()),
    );

    if (result != null && result is Map) {
      setState(() {
        deliverylocation = result['location'];
        selectedadress = result['address'];
      });
    }
  }

  Future<void> addcard() async {
    final result = await Navigator.push(
      context,
      MaterialPageRoute(builder: (context) => const CreditCardPage()),
    );

    if (result == true) {
      await getsavedcards();
    }
  }

  @override
  Widget build(BuildContext context) {
    final cartModel = Provider.of<CartModel>(context);

    return Scaffold(
      body: CustomScrollView(
        slivers: [
          SliverAppBar(
            title: const Text('My Cart'),
            floating: true,
            snap: true,
            actions: [
              IconButton(
                onPressed: () {
                  cartModel.emptyCart();
                },
                icon: const Icon(Icons.delete_outline),
              ),
            ],
          ),
          SliverToBoxAdapter(
            child: Padding(
              padding: const EdgeInsets.all(20.0),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  GestureDetector(
                    onTap: pickdeliveryloc,
                    child: Container(
                      padding: const EdgeInsets.all(15),
                      decoration: BoxDecoration(
                        color: Colors.grey[100],
                        borderRadius: BorderRadius.circular(15),
                      ),
                      child: Row(
                        children: [
                          const Icon(Icons.location_on, color: Colors.orange),
                          const SizedBox(width: 10),
                          Expanded(
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                const Text(
                                  'Deliver to:',
                                  style: TextStyle(
                                    color: Colors.grey,
                                    fontSize: 14,
                                  ),
                                ),
                                if (deliverylocation != null)
                                  Column(
                                    crossAxisAlignment:
                                        CrossAxisAlignment.start,
                                    children: [
                                      Text(
                                        selectedadress,
                                        style: const TextStyle(
                                          color: Colors.green,
                                          fontSize: 14,
                                          fontWeight: FontWeight.bold,
                                        ),
                                      ),
                                      Text(
                                        'Lat: ${deliverylocation!.latitude.toStringAsFixed(4)}, '
                                        'Lon: ${deliverylocation!.longitude.toStringAsFixed(4)}',
                                        style: const TextStyle(
                                          color: Colors.grey,
                                          fontSize: 12,
                                        ),
                                      ),
                                    ],
                                  ),
                                if (deliverylocation == null)
                                  const Text(
                                    'Select a location',
                                    style: TextStyle(
                                      color: Colors.red,
                                      fontSize: 12,
                                    ),
                                  ),
                              ],
                            ),
                          ),
                          const Icon(
                            Icons.arrow_forward_ios,
                            size: 16,
                            color: Colors.grey,
                          ),
                        ],
                      ),
                    ),
                  ),
                  const SizedBox(height: 20),
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      const Text(
                        'Items in Cart',
                        style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.bold,
                        ),
                      ),
                      Text(
                        '${cartModel.itemCount} items',
                        style: TextStyle(fontSize: 16, color: Colors.grey[600]),
                      ),
                    ],
                  ),
                  const SizedBox(height: 15),
                  cartModel.items.isEmpty
                      ? const Center(
                        child: Text(
                          'Your cart is empty',
                          style: TextStyle(fontSize: 16, color: Colors.grey),
                        ),
                      )
                      : ListView.builder(
                        shrinkWrap: true,
                        physics: const NeverScrollableScrollPhysics(),
                        itemCount: cartModel.items.length,
                        itemBuilder: (context, index) {
                          final item = cartModel.items[index];
                          return cartitem(
                            context,
                            item.name,
                            item.price,
                            item.quantity.toString(),
                            item.imageUrl,
                            index,
                          );
                        },
                      ),
                  const SizedBox(height: 20),
                  Container(
                    padding: const EdgeInsets.all(15),
                    decoration: BoxDecoration(
                      color: Colors.grey[100],
                      borderRadius: BorderRadius.circular(15),
                    ),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            const Text(
                              'Payment Method',
                              style: TextStyle(
                                fontSize: 18,
                                fontWeight: FontWeight.bold,
                              ),
                            ),
                            IconButton(
                              onPressed: addcard,
                              icon: const Icon(Icons.add, color: Colors.orange),
                              padding: EdgeInsets.zero,
                              constraints: const BoxConstraints(),
                            ),
                          ],
                        ),
                        const SizedBox(height: 10),
                        GestureDetector(
                          onTap: () {
                            setState(() {
                              cashondelivery = true;
                              chosencard = null;
                            });
                          },
                          child: Container(
                            padding: const EdgeInsets.all(10),
                            decoration: BoxDecoration(
                              color:
                                  cashondelivery
                                      ? Colors.orange[100]
                                      : Colors.white,
                              borderRadius: BorderRadius.circular(10),
                              border: Border.all(
                                color:
                                    cashondelivery
                                        ? Colors.orange
                                        : Colors.grey,
                              ),
                            ),
                            child: Row(
                              children: [
                                Icon(
                                  Icons.money,
                                  color:
                                      cashondelivery
                                          ? Colors.orange
                                          : Colors.grey,
                                ),
                                const SizedBox(width: 10),
                                const Text(
                                  'Cash on Delivery',
                                  style: TextStyle(
                                    fontSize: 16,
                                    color: Colors.black,
                                  ),
                                ),
                              ],
                            ),
                          ),
                        ),
                        const SizedBox(height: 10),
                        SizedBox(
                          height: 150,
                          child: SingleChildScrollView(
                            child: Column(
                              children:
                                  savedcards.map((card) {
                                    final cardData = card.split('|');
                                    final cardNumber = cardData[0];
                                    final lastFourDigits = cardNumber.substring(
                                      cardNumber.length - 4,
                                    );
                                    return GestureDetector(
                                      onTap: () {
                                        setState(() {
                                          cashondelivery = false;
                                          chosencard = card;
                                        });
                                      },
                                      child: Container(
                                        padding: const EdgeInsets.all(10),
                                        margin: const EdgeInsets.only(
                                          bottom: 10,
                                        ),
                                        decoration: BoxDecoration(
                                          color:
                                              chosencard == card
                                                  ? Colors.orange[100]
                                                  : Colors.white,
                                          borderRadius: BorderRadius.circular(
                                            10,
                                          ),
                                          border: Border.all(
                                            color:
                                                chosencard == card
                                                    ? Colors.orange
                                                    : Colors.grey,
                                          ),
                                        ),
                                        child: Row(
                                          children: [
                                            Icon(
                                              Icons.credit_card,
                                              color:
                                                  chosencard == card
                                                      ? Colors.orange
                                                      : Colors.grey,
                                            ),
                                            const SizedBox(width: 10),
                                            Text(
                                              'Card ending in $lastFourDigits',
                                              style: const TextStyle(
                                                fontSize: 16,
                                                color: Colors.black,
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
                  ),
                  const SizedBox(height: 20),
                  Container(
                    padding: const EdgeInsets.all(15),
                    decoration: BoxDecoration(
                      color: Colors.grey[100],
                      borderRadius: BorderRadius.circular(15),
                    ),
                    child: Column(
                      children: [
                        countrow(
                          'Subtotal',
                          'DA${cartModel.subtotal.toStringAsFixed(2)}',
                        ),
                        const SizedBox(height: 10),
                        countrow(
                          'Delivery Fee',
                          'DA${cartModel.deliveryFee.toStringAsFixed(2)}',
                        ),
                        const SizedBox(height: 10),
                        countrow(
                          'Discount',
                          '-DA${cartModel.discount.toStringAsFixed(2)}',
                          isDiscount: true,
                        ),
                        const Divider(height: 20),
                        countrow(
                          'Total',
                          'DA${cartModel.total.toStringAsFixed(2)}',
                          isTotal: true,
                        ),
                      ],
                    ),
                  ),
                  const SizedBox(height: 20),
                  SizedBox(
                    width: double.infinity,
                    child: ElevatedButton(
                      onPressed:
                          deliverylocation == null ||
                                  cartModel.items.isEmpty
                              ? null
                              : () async {
                                ScaffoldMessenger.of(context).showSnackBar(
                                  const SnackBar(
                                    content: Text('Processing your order...'),
                                    backgroundColor: Colors.orange,
                                  ),
                                );

                                try {
                                  final prefs =
                                      await SharedPreferences.getInstance();
                                  final userID = prefs.getInt('userID');
                                  final name = prefs.getString('name');
                                  final email = prefs.getString('email');

                                  if (userID == null || userID == 0) {
                                    ScaffoldMessenger.of(context).showSnackBar(
                                      const SnackBar(
                                        content: Text(
                                          'Please log in to place an order',
                                        ),
                                        backgroundColor: Colors.red,
                                      ),
                                    );
                                    return;
                                  }

                                  final paymentMethod =
                                      cashondelivery
                                          ? 'Cash on Delivery'
                                          : 'Credit Card';

                                  final orderData = {
                                    'userID': userID,
                                    'nom': name ?? 'Guest',
                                    'email': email ?? '',
                                    'price': cartModel.total,
                                    'paymethode': paymentMethod,
                                    'adress': selectedadress,
                                    'location': {
                                      'latitude':
                                          deliverylocation!.latitude,
                                      'longitude':
                                          deliverylocation!.longitude,
                                    },
                                    'items':
                                        cartModel.items.map((item) {
                                          return {
                                            'name': item.name,
                                            'quantity': item.quantity,
                                            'imageUrl': item.imageUrl ?? '',
                                          };
                                        }).toList(),
                                  };

                                  print('Sending order data: $orderData');

                                  final url =
                                      'http://192.168.1.5/php/order.php';
                                  final response = await http.post(
                                    Uri.parse(url),
                                    headers: {
                                      'Content-Type': 'application/json',
                                    },
                                    body: jsonEncode(orderData),
                                  );

                                  print(
                                    'Response status: ${response.statusCode}',
                                  );
                                  print('Response body: ${response.body}');

                                  final responseData = jsonDecode(
                                    response.body,
                                  );

                                  if (response.statusCode == 200 &&
                                      responseData['status'] == 'success') {
                                    ScaffoldMessenger.of(context).showSnackBar(
                                      SnackBar(
                                        content: Text(
                                          'Order #${responseData['orderId']} placed successfully!',
                                        ),
                                        backgroundColor: const Color.fromARGB(
                                          255,
                                          0,
                                          255,
                                          4,
                                        ),
                                      ),
                                    );
                                    cartModel.emptyCart();
                                  } else {
                                    ScaffoldMessenger.of(context).showSnackBar(
                                      SnackBar(
                                        content: Text(
                                          'Failed to place order: ${responseData['message']}',
                                        ),
                                        backgroundColor: Colors.red,
                                      ),
                                    );
                                  }
                                } catch (e) {
                                  print('Exception during checkout: $e');
                                  ScaffoldMessenger.of(context).showSnackBar(
                                    SnackBar(
                                      content: Text('Error: $e'),
                                      backgroundColor: Colors.red,
                                    ),
                                  );
                                }
                              },
                      style: ElevatedButton.styleFrom(
                        backgroundColor:
                            deliverylocation == null ||
                                    cartModel.items.isEmpty
                                ? Colors.grey
                                : Colors.orange,
                        padding: const EdgeInsets.symmetric(vertical: 15),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(15),
                        ),
                      ),
                      child: const Text(
                        'Checkout',
                        style: TextStyle(
                          fontSize: 16,
                          fontWeight: FontWeight.bold,
                        ),
                      ),
                    ),
                  ),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget cartitem(
    BuildContext context,
    String title,
    String price,
    String quantity,
    String? imageUrl,
    int index,
  ) {
    final cartModel = Provider.of<CartModel>(context, listen: false);

    return Container(
      margin: const EdgeInsets.only(bottom: 15),
      padding: const EdgeInsets.all(12),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(15),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.05),
            blurRadius: 10,
            offset: const Offset(0, 5),
          ),
        ],
      ),
      child: Row(
        children: [
          Container(
            width: 70,
            height: 70,
            decoration: BoxDecoration(
              borderRadius: BorderRadius.circular(10),
              color: Colors.grey[300],
              image:
                  imageUrl != null
                      ? DecorationImage(
                        image: NetworkImage(imageUrl),
                        fit: BoxFit.cover,
                      )
                      : const DecorationImage(
                        image: NetworkImage('https://via.placeholder.com/70'),
                        fit: BoxFit.cover,
                      ),
            ),
          ),
          const SizedBox(width: 15),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  title,
                  style: const TextStyle(
                    fontSize: 16,
                    fontWeight: FontWeight.bold,
                  ),
                ),
                const SizedBox(height: 5),
                Text(
                  price,
                  style: const TextStyle(
                    fontWeight: FontWeight.bold,
                    fontSize: 16,
                    color: Colors.orange,
                  ),
                ),
              ],
            ),
          ),
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
            decoration: BoxDecoration(
              color: Colors.grey[200],
              borderRadius: BorderRadius.circular(10),
            ),
            child: Row(
              children: [
                GestureDetector(
                  onTap: () {
                    cartModel.decreaseQty(index);
                  },
                  child: const Icon(Icons.remove, size: 18),
                ),
                Padding(
                  padding: const EdgeInsets.symmetric(horizontal: 10),
                  child: Text(
                    quantity,
                    style: const TextStyle(fontWeight: FontWeight.bold),
                  ),
                ),
                GestureDetector(
                  onTap: () {
                    cartModel.increaseQty(index);
                  },
                  child: const Icon(Icons.add, size: 18),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget countrow(
    String label,
    String value, {
    bool isTotal = false,
    bool isDiscount = false,
  }) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(
          label,
          style: TextStyle(
            fontSize: isTotal ? 16 : 14,
            fontWeight: isTotal ? FontWeight.bold : FontWeight.normal,
            color: isTotal ? Colors.black : Colors.grey[600],
          ),
        ),
        Text(
          value,
          style: TextStyle(
            fontSize: isTotal ? 16 : 14,
            fontWeight: FontWeight.bold,
            color:
                isDiscount
                    ? Colors.green
                    : (isTotal ? Colors.black : Colors.grey[600]),
          ),
        ),
      ],
    );
  }
}
