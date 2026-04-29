package com.sintya.controller.view;

import com.sintya.entity.Concert;
import com.sintya.service.ConcertService;
import org.springframework.stereotype.Controller;
import org.springframework.ui.Model;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@Controller
@RequestMapping("/guest")
public class GuestViewController {

    private final ConcertService concertService;

    public GuestViewController(ConcertService concertService) {
        this.concertService = concertService;
    }

    // halaman utama guest
    @GetMapping({"", "/index"})
    public String guestHome(Model model) {
        List<Concert> concerts = concertService.getAllConcerts();
        model.addAttribute("concerts", concerts);
        return "guest/index";
    }

    // detail concert
    @GetMapping("/concert/{id}")
    public String concertDetail(@PathVariable Long id, Model model) {
        Concert concert = concertService.getConcertById(id);
        model.addAttribute("concert", concert);
        return "guest/detail";
    }
}
