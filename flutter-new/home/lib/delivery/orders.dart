import 'dart:convert';
import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:home/delivery/history.dart';
import 'package:url_launcher/url_launcher.dart';
import 'package:http/http.dart' as http;
import 'package:home/delivery/getorders.dart';
import 'package:home/delivery/profilepage.dart';

class DeliveryScreen extends StatefulWidget {
  const DeliveryScreen({super.key});

  @override
  State<DeliveryScreen> createState() => _DeliveryScreenState();
}

class _DeliveryScreenState extends State<DeliveryScreen>
    with SingleTickerProviderStateMixin {
  late TabController pagecontroller;
  List<Order> newOrders = [];
  List<Order> activeOrders = [];
  bool isLoading = true;

  @override
  void initState() {
    super.initState();
    pagecontroller = TabController(length: 2, vsync: this);
    fetchorder();
  }

  Future<void> fetchorder() async {
    try {
      List<Order> fetchedOrders = await fetchOrders();
      setState(() {
        newOrders = fetchedOrders.where((order) => !order.isActive).toList();
        activeOrders = fetchedOrders.where((order) => order.isActive).toList();
        isLoading = false;
      });
    } catch (e) {
      setState(() {
        isLoading = false;
      });
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Failed to load orders: $e'),
          backgroundColor: Colors.red,
        ),
      );
    }
  }

  Future<void> lunchmaps(String address) async {
    await Clipboard.setData(ClipboardData(text: address));

    final Uri googleMapsUrl = Uri.parse(
      'https://www.google.com/maps/dir/?api=1&destination=${Uri.encodeComponent(address)}&travelmode=driving',
    );

    try {
      if (await canLaunchUrl(googleMapsUrl)) {
        await launchUrl(googleMapsUrl);
      } else {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Could not launch Google Maps')),
        );
      }
    } catch (e) {
      ScaffoldMessenger.of(
        context,
      ).showSnackBar(SnackBar(content: Text('Error: $e')));
    }
  }

  void acceptorder(Order order, int index) async {
    await lunchmaps(order.userAddress);
    setState(() {
      Order activeOrder = Order(
        id: order.id,
        customerName: order.customerName,
        phoneNumber: order.phoneNumber,
        storeAddress: order.storeAddress,
        userAddress: order.userAddress,
        distance: order.distance,
        price: order.price,
        isPaid: order.isPaid,
        isActive: true,
      );

      activeOrders.add(activeOrder);
      newOrders.removeAt(index);
    });
    pagecontroller.animateTo(1);
  }

  void rejectorder(int index) {
    setState(() {
      newOrders.removeAt(index);
    });
  }

  Future<void> delivred(int index) async {
    try {
      final order = activeOrders[index];

      final Map<String, dynamic> data = {
        'name': order.customerName,
        'phone': order.phoneNumber,
        'address': order.userAddress,
        'status': 'delivered',
        'price': order.price.toString(),
        'orderId': order.id,
      };

      final response = await http.post(
        Uri.parse('http://192.168.1.5/php/updatestatu.php'),
        headers: {'Content-Type': 'application/json'},
        body: jsonEncode(data),
      );

      final result = jsonDecode(response.body);

      if (result['success'] == true) {
        setState(() {
          activeOrders[index] = Order(
            id: order.id,
            customerName: order.customerName,
            phoneNumber: order.phoneNumber,
            storeAddress: order.storeAddress,
            userAddress: order.userAddress,
            distance: order.distance,
            price: order.price,
            isPaid: order.isPaid,
            isActive: false,
            isDelivered: true,
          );
        });

        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Order marked as delivered')),
        );
      } else {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('Error: ${result['error'] ?? "Unknown error"}'),
          ),
        );
      }
    } catch (e) {
      ScaffoldMessenger.of(
        context,
      ).showSnackBar(SnackBar(content: Text('Error: $e')));
    }
  }

  Future<void> notdelivred(int index) async {
    try {
      final order = activeOrders[index];

      final Map<String, dynamic> data = {
        'name': order.customerName,
        'phone': order.phoneNumber,
        'address': order.userAddress,
        'status': 'rejected',
        'price': order.price.toString(),
        'orderId': order.id,
      };

      final response = await http.post(
        Uri.parse('http://192.168.1.5/php/updatestatu.php'),
        headers: {'Content-Type': 'application/json'},
        body: jsonEncode(data),
      );

      final result = jsonDecode(response.body);

      if (result['success'] == true) {
        setState(() {
          activeOrders[index] = Order(
            id: order.id,
            customerName: order.customerName,
            phoneNumber: order.phoneNumber,
            storeAddress: order.storeAddress,
            userAddress: order.userAddress,
            distance: order.distance,
            price: order.price,
            isPaid: order.isPaid,
            isActive: false,
            notDelivered: true,
          );
        });

        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Order marked as not delivered')),
        );
      } else {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('Error: ${result['error'] ?? "Unknown error"}'),
          ),
        );
      }
    } catch (e) {
      ScaffoldMessenger.of(
        context,
      ).showSnackBar(SnackBar(content: Text('Error: $e')));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: SafeArea(
        child: Column(
          children: [
            buildHeader(),
            buildTabBar(),
            Expanded(
              child:
                  isLoading
                      ? const Center(child: CircularProgressIndicator())
                      : TabBarView(
                        controller: pagecontroller,
                        children: [neworderlist(), activeorderlist()],
                      ),
            ),
            bottomnavbar(),
          ],
        ),
      ),
    );
  }

  Widget buildHeader() {
    return Container(
      color: const Color.fromARGB(231, 255, 72, 0),
      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          const Text(
            'Delivery',
            style: TextStyle(
              color: Colors.white,
              fontSize: 18,
              fontWeight: FontWeight.bold,
            ),
          ),
          Row(
            children: [
              IconButton(
                icon: const Icon(Icons.history, color: Colors.white),
                onPressed: () {
                  Navigator.push(
                    context,
                    MaterialPageRoute(
                      builder: (context) => const DeliveryHistoryScreen(),
                    ),
                  );
                },
              ),
              IconButton(
                icon: const Icon(Icons.refresh, color: Colors.white),
                onPressed: () {
                  setState(() {
                    isLoading = true;
                  });
                  fetchorder();
                },
              ),
            ],
          ),
        ],
      ),
    );
  }

  Widget buildTabBar() {
    return TabBar(
      controller: pagecontroller,
      tabs: const [Tab(text: 'New Order'), Tab(text: 'Active Order')],
      labelColor: const Color.fromARGB(231, 255, 72, 0),
      unselectedLabelColor: Colors.grey,
      indicatorColor: const Color.fromARGB(231, 255, 72, 0),
      indicatorWeight: 3,
    );
  }

  Widget neworderlist() {
    return newOrders.isEmpty
        ? const Center(child: Text('No new orders available'))
        : ListView.builder(
          itemCount: newOrders.length,
          padding: const EdgeInsets.all(16),
          itemBuilder: (context, index) {
            return ordercard(newOrders[index], index, isNew: true);
          },
        );
  }

  Widget activeorderlist() {
    return activeOrders.isEmpty
        ? const Center(child: Text('No active orders'))
        : ListView.builder(
          itemCount: activeOrders.length,
          padding: const EdgeInsets.all(16),
          itemBuilder: (context, index) {
            return ordercard(activeOrders[index], index, isNew: false);
          },
        );
  }

  Widget ordercard(Order order, int index, {required bool isNew}) {
    return Card(
      margin: const EdgeInsets.only(bottom: 16),
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8)),
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              order.customerName,
              style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16),
            ),

            if (!isNew) ...[
              const SizedBox(height: 4),
              Row(
                children: [
                  const Icon(
                    Icons.phone,
                    size: 16,
                    color: Color.fromARGB(231, 255, 72, 0),
                  ),
                  const SizedBox(width: 4),
                  Text(
                    order.phoneNumber,
                    style: const TextStyle(
                      color: Color.fromARGB(255, 0, 0, 0),
                      fontWeight: FontWeight.w500,
                    ),
                  ),
                ],
              ),
            ],

            const SizedBox(height: 8),

            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text(
                  'DA${order.price.toStringAsFixed(2)}',
                  style: const TextStyle(
                    fontWeight: FontWeight.bold,
                    fontSize: 16,
                    color: Color.fromARGB(231, 255, 72, 0),
                  ),
                ),
                Text(
                  order.isPaid ? 'Paid' : 'Cash on Delivery',
                  style: TextStyle(
                    fontWeight: FontWeight.w500,
                    color:
                        order.isPaid
                            ? Colors.green
                            : const Color.fromARGB(231, 255, 72, 0),
                  ),
                ),
              ],
            ),
            const Divider(height: 24),

            adressrow(
              icon: Icons.store,
              title: 'Store Address',
              address: order.storeAddress,
            ),
            const SizedBox(height: 16),

            adressrow(
              icon: Icons.location_on,
              title: 'User Address',
              address: order.userAddress,
            ),
            const SizedBox(height: 16),

            const SizedBox(height: 8),
            Text(
              'Approx: ${order.distance} km',
              style: const TextStyle(
                fontWeight: FontWeight.w500,
                color: Colors.grey,
              ),
            ),

            if (isNew) ...[
              const SizedBox(height: 16),
              Row(
                children: [
                  Expanded(
                    child: ElevatedButton(
                      onPressed: () => acceptorder(order, index),
                      style: ElevatedButton.styleFrom(
                        backgroundColor: Colors.green,
                        padding: const EdgeInsets.symmetric(vertical: 12),
                      ),
                      child: const Text(
                        'ACCEPT',
                        style: TextStyle(color: Colors.white),
                      ),
                    ),
                  ),
                  const SizedBox(width: 16),
                  Expanded(
                    child: ElevatedButton(
                      onPressed: () => rejectorder(index),
                      style: ElevatedButton.styleFrom(
                        backgroundColor: Colors.redAccent,
                        padding: const EdgeInsets.symmetric(vertical: 12),
                      ),
                      child: const Text(
                        'REJECT',
                        style: TextStyle(color: Colors.white),
                      ),
                    ),
                  ),
                ],
              ),
            ],

            if (!isNew && order.isActive) ...[
              const SizedBox(height: 16),
              Row(
                children: [
                  Expanded(
                    child: ElevatedButton(
                      onPressed: () => delivred(index),
                      style: ElevatedButton.styleFrom(
                        backgroundColor: Colors.green,
                        padding: const EdgeInsets.symmetric(vertical: 12),
                      ),
                      child: const Text(
                        'DELIVERED',
                        style: TextStyle(color: Colors.white),
                      ),
                    ),
                  ),
                  const SizedBox(width: 16),
                  Expanded(
                    child: ElevatedButton(
                      onPressed: () => notdelivred(index),
                      style: ElevatedButton.styleFrom(
                        backgroundColor: Colors.redAccent,
                        padding: const EdgeInsets.symmetric(vertical: 12),
                      ),
                      child: const Text(
                        'NOT DELIVERED',
                        style: TextStyle(color: Colors.white),
                      ),
                    ),
                  ),
                ],
              ),
            ],

            if (!isNew && order.isDelivered) ...[
              const SizedBox(height: 16),
              Container(
                padding: const EdgeInsets.symmetric(
                  horizontal: 12,
                  vertical: 6,
                ),
                decoration: BoxDecoration(
                  color: Colors.green.withOpacity(0.1),
                  borderRadius: BorderRadius.circular(4),
                  border: Border.all(color: Colors.green),
                ),
                child: const Text(
                  'Delivered',
                  style: TextStyle(
                    color: Colors.green,
                    fontWeight: FontWeight.bold,
                  ),
                ),
              ),
            ],
            if (!isNew && order.notDelivered) ...[
              const SizedBox(height: 16),
              Container(
                padding: const EdgeInsets.symmetric(
                  horizontal: 12,
                  vertical: 6,
                ),
                decoration: BoxDecoration(
                  color: const Color.fromARGB(
                    255,
                    255,
                    25,
                    25,
                  ).withOpacity(0.1),
                  borderRadius: BorderRadius.circular(4),
                  border: Border.all(
                    color: const Color.fromARGB(255, 255, 47, 47),
                  ),
                ),
                child: const Text(
                  'Not Delivered',
                  style: TextStyle(
                    color: Color.fromARGB(255, 255, 0, 0),
                    fontWeight: FontWeight.bold,
                  ),
                ),
              ),
            ],
          ],
        ),
      ),
    );
  }

  Widget adressrow({
    required IconData icon,
    required String title,
    required String address,
  }) {
    return Row(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Icon(icon, color: const Color.fromARGB(231, 255, 72, 0), size: 20),
        const SizedBox(width: 8),
        Expanded(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(
                title,
                style: const TextStyle(color: Colors.grey, fontSize: 12),
              ),
              const SizedBox(height: 4),
              Text(
                address,
                style: const TextStyle(fontWeight: FontWeight.w500),
              ),
            ],
          ),
        ),
      ],
    );
  }

  Widget bottomnavbar() {
    return Container(
      height: 60,
      decoration: BoxDecoration(
        color: Colors.white,
        boxShadow: [
          BoxShadow(
            color: Colors.grey.withOpacity(0.3),
            blurRadius: 10,
            offset: const Offset(0, -2),
          ),
        ],
      ),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceAround,
        children: [
          IconButton(
            icon: Icon(
              Icons.home,
              color:
                  pagecontroller.index == 0
                      ? const Color.fromARGB(231, 255, 72, 0)
                      : Colors.grey,
            ),
            onPressed: () => pagecontroller.animateTo(0),
          ),

          IconButton(
            icon: Icon(
              Icons.delivery_dining,
              color:
                  pagecontroller.index == 1
                      ? const Color.fromARGB(231, 255, 72, 0)
                      : Colors.grey,
            ),
            onPressed: () {
              if (activeOrders.isNotEmpty) {
              } else {
                ScaffoldMessenger.of(context).showSnackBar(
                  const SnackBar(
                    content: Text('No active orders to display.'),
                    backgroundColor: Colors.red,
                  ),
                );
              }
            },
          ),

          IconButton(
            icon: const Icon(Icons.person),
            color: Colors.grey,
            onPressed: () {
              Navigator.push(
                context,
                MaterialPageRoute(builder: (context) => const ProfilePage()),
              );
            },
          ),
        ],
      ),
    );
  }
}
