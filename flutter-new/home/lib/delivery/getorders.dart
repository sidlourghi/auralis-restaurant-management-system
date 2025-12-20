import 'dart:convert';
import 'package:http/http.dart' as http;

class Order {
  final String id;
  final String customerName;
  final String phoneNumber;
  final String storeAddress;
  final String userAddress;
  final double distance;
  final double price;
  final bool isPaid;
  bool isActive;
  bool isDelivered;
  bool notDelivered;

  Order({
    required this.id,
    required this.customerName,
    required this.phoneNumber,
    required this.storeAddress,
    required this.userAddress,
    required this.distance,
    required this.price,
    required this.isPaid,
    this.isActive = false,
    this.isDelivered = false,
    this.notDelivered = false,
  });

  factory Order.fromJson(Map<String, dynamic> json) {
    return Order(
      id: json['id'].toString(),
      customerName: json['customerName'].toString(),
      phoneNumber: json['phoneNumber'].toString(),
      storeAddress: json['storeAddress'].toString(),
      userAddress: json['userAddress'].toString(),
      distance: double.parse(json['distance'].toString()),
      price: double.parse(json['price'].toString()),
      isPaid: json['isPaid'].toString().toLowerCase() == 'true',
    );
  }
}

Future<List<Order>> fetchOrders() async {
  final response = await http.get(Uri.parse('http://192.168.1.5/php/displayorders.php'));
  final List<dynamic> data = jsonDecode(response.body);
  return data.map((order) => Order.fromJson(order)).toList();
}