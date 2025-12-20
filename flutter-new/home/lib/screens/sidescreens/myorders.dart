import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:flutter/material.dart';
import 'package:shared_preferences/shared_preferences.dart';

class MyOrders extends StatefulWidget {
  const MyOrders({super.key});

  @override
  State<MyOrders> createState() => _MyOrdersState();
}

class _MyOrdersState extends State<MyOrders> {
  List<Order> oders = [];
  bool loading = true;
  int? userId;

  @override
  void initState() {
    super.initState();
    loadorders();
  }

  Future<void> loadorders() async {
    final prefs = await SharedPreferences.getInstance();
    setState(() {
      userId = prefs.getInt('userID');
    });
    await disporders();
  }

  Future<void> disporders() async {
    try {
      final response = await http.get(
        Uri.parse(
          'http://192.168.1.5/php/disporders.php?userID=$userId',
        ),
      );

      if (response.statusCode == 200) {
        final List<dynamic> data = jsonDecode(response.body);
        setState(() {
          oders = data.map((order) => Order.fromJson(order)).toList();
          loading = false;
        });
      } else {
        throw Exception('Failed to load orders');
      }
    } catch (e) {
      setState(() {
        loading = false;
      });
      ScaffoldMessenger.of(
        context,
      ).showSnackBar(SnackBar(content: Text('Error: $e')));
    }
  }

  Future<void> cancel(int orderId) async {
    try {
      final response = await http.post(
        Uri.parse('http://192.168.1.5/php/cancel.php'),
        headers: {'Content-Type': 'application/json'},
        body: jsonEncode({'orderId': orderId}),
      );

      final result = jsonDecode(response.body);
      if (result['success'] == true) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Order #${result['orderId']} cancelled')),
        );
        await disporders();
      }
    } catch (e) {
      ScaffoldMessenger.of(
        context,
      ).showSnackBar(SnackBar(content: Text('Failed to cancel order')));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('My Orders'),
        actions: [
          IconButton(icon: const Icon(Icons.refresh), onPressed: disporders),
        ],
      ),
      body:
          loading
              ? const Center(child: CircularProgressIndicator())
              : oders.isEmpty
              ? const Center(child: Text('No orders found'))
              : ListView.builder(
                itemCount: oders.length,
                itemBuilder: (context, index) {
                  final order = oders[index];
                  return OrderCard(
                    order: order,
                    onCancel: () => cancel(order.id!),
                  );
                },
              ),
    );
  }
}

class OrderCard extends StatelessWidget {
  final Order order;
  final VoidCallback onCancel;

  const OrderCard({super.key, required this.order, required this.onCancel});

  @override
  Widget build(BuildContext context) {
    return Card(
      margin: const EdgeInsets.all(8),
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text(
                  'Order #${order.id}',
                  style: const TextStyle(
                    fontWeight: FontWeight.bold,
                    fontSize: 18,
                  ),
                ),
                Text(
                  'DA${order.price.toStringAsFixed(2)}',
                  style: const TextStyle(
                    fontWeight: FontWeight.bold,
                    color: Colors.orange,
                  ),
                ),
              ],
            ),
            const SizedBox(height: 8),
            Text('Status: ${order.status ?? 'Pending'}'),
            const SizedBox(height: 8),
            Text('Payment: ${order.isPaid ? 'Paid' : 'Cash on Delivery'}'),
            const SizedBox(height: 8),
            const Text(
              'Delivery Address:',
              style: TextStyle(fontWeight: FontWeight.bold),
            ),
            Text(order.userAddress),
            const SizedBox(height: 16),
            if (order.status?.toLowerCase() != 'delivered' &&
                order.status?.toLowerCase() != 'cancelled')
              ElevatedButton(
                onPressed: onCancel,
                style: ElevatedButton.styleFrom(
                  backgroundColor: Colors.red,
                  minimumSize: const Size(double.infinity, 48),
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(8),
                  ),
                ),
                child: const Text(
                  'Cancel Order',
                  style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
                ),
              ),
          ],
        ),
      ),
    );
  }
}

class Order {
  final int? id;
  final String customerName;
  final String phoneNumber;
  final String storeAddress;
  final String userAddress;
  final double distance;
  final double price;
  final bool isPaid;
  final String? status;

  Order({
    this.id,
    required this.customerName,
    required this.phoneNumber,
    required this.storeAddress,
    required this.userAddress,
    required this.distance,
    required this.price,
    required this.isPaid,
    this.status,
  });

  factory Order.fromJson(Map<String, dynamic> json) {
    return Order(
      id: json['id'],
      customerName: json['customerName'],
      phoneNumber: json['phoneNumber'],
      storeAddress: json['storeAddress'],
      userAddress: json['userAddress'],
      distance: json['distance']?.toDouble() ?? 0.0,
      price: json['price']?.toDouble() ?? 0.0,
      isPaid: json['isPaid'] ?? false,
      status: json['state'],
    );
  }
}
