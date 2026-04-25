package models;

import lombok.*;
import java.math.BigDecimal;
import java.time.LocalDateTime;

@Data
@NoArgsConstructor
@AllArgsConstructor
@Builder
public class Item {
    private int itemId;
    private int collectionId;
    private String itemName;
    private String itemCategory;
    private String itemImagePath;
    private BigDecimal marketValue;
    private String originCountry;
    private String usagePeriod;
    private String itemHistory;
    private boolean hasOriginalLabel;
    private LocalDateTime additionDate;
}