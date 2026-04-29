package com.sintya.controller;

import com.sintya.entity.User;
import com.sintya.service.UserService;
import org.springframework.web.bind.annotation.*;

import java.util.Map;

@RestController
@RequestMapping("/api/users")
public class UserController {

    private final UserService userService;

    public UserController(UserService userService) {
        this.userService = userService;
    }

    // ================= REGISTER USER =================
    @PostMapping("/register")
    public Map<String, Object> register(@RequestBody User user) {
        return userService.register(user);
    }

    // ================= REGISTER ADMIN =================
    @PostMapping("/register-admin")
    public Map<String, Object> registerAdmin(@RequestBody User user) {
        return userService.registerAdmin(user);
    }

    // ================= LOGIN (USER & ADMIN) =================
    @PostMapping("/login")
    public Map<String, Object> login(@RequestBody User user) {
        return userService.login(user.getEmail(), user.getPassword());
    }
}
