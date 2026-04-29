package com.sintya.controller;

import com.sintya.entity.Order;
import com.sintya.service.OrderService;
import com.sintya.config.JwtUtil;
import org.springframework.web.bind.annotation.*;

import jakarta.servlet.http.HttpServletRequest;
import java.util.List;
import java.util.Map;

@RestController
@RequestMapping("/api/orders")
public class OrderController {

    private final OrderService orderService;
    private final JwtUtil jwtUtil;

    public OrderController(OrderService orderService, JwtUtil jwtUtil) {
        this.orderService = orderService;
        this.jwtUtil = jwtUtil;
    }

    // ================= BUY TICKET =================
    @PostMapping("/buy")
    public Order buyTicket(@RequestBody Map<String, Object> body,
                           HttpServletRequest request) {

        String email = extractEmail(request);

        Long concertId = Long.valueOf(body.get("concertId").toString());
        Integer quantity = Integer.valueOf(body.get("quantity").toString());

        return orderService.buyTicket(email, concertId, quantity);
    }

    // ================= GET MY ORDERS (USER) =================
    @GetMapping("/my")
    public List<Order> getMyOrders(HttpServletRequest request) {

        String email = extractEmail(request);
        return orderService.getMyOrders(email);
    }

    // ================= GET ALL ORDERS (ADMIN) =================
    @GetMapping("/admin")
    public List<Order> getAllOrdersForAdmin(HttpServletRequest request) {

        String email = extractEmail(request);
        return orderService.getAllOrdersForAdmin(email);
    }

    // ================= JWT HELPER =================
    private String extractEmail(HttpServletRequest request) {
        String authHeader = request.getHeader("Authorization");

        if (authHeader == null || !authHeader.startsWith("Bearer ")) {
            throw new RuntimeException("Token tidak valid");
        }

        String token = authHeader.substring(7);
        return jwtUtil.getEmailFromToken(token);
    }
}
