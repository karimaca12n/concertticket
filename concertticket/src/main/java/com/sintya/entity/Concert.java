package com.sintya.entity;

import jakarta.persistence.*;
import lombok.*;

@Entity
@Table(name = "concerts")
@Data
@NoArgsConstructor
@AllArgsConstructor
public class Concert {

    @Id
    @GeneratedValue(strategy = GenerationType.IDENTITY)
    @Column(name = "id_concert")
    private Long idConcert;

    @Column(name = "concert_name", nullable = false)
    private String concertName;

    @Column(name = "artist", nullable = false)
    private String artist;

    @Column(name = "location", nullable = false)
    private String location;

    @Column(name = "concert_date", nullable = false)
    private String concertDate;

    @Column(name = "ticket_price", nullable = false)
    private Double ticketPrice;

    @Column(name = "available_seat", nullable = false)
    private Integer availableSeat;

    
}
