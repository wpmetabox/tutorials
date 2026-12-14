{% set group = attribute( site, 'news-ticker' ) %}
{% if group.enable_news_ticker %}
<div class="news-ticker-wrapper position-{{ group.ticker_position.value }}">
    {% if group.show_label %}
        <div class="ticker-label">
            {{ group.ticker_label_text }}
        </div>
    {% endif %}
    <div class="news-ticker">
        <div class="ticker-track direction-{{ group.scroll_direction.value }}" data-pause-hover="true" >
            {% for i in 1..2 %}
                {% for clone in group.ticker_items %}
                    <div class="ticker-item">
                        {% if clone.url %}
                            <a href="{{ clone.url }}" target="_blank"> {{ clone.headline }}</a>
                        {% else %}
                            <span>{{ clone.headline }}</span>
                        {% endif %}
                    </div>
                    <span class="ticker-separator">•</span>
                {% endfor %}
            {% endfor %}
        </div>
    </div>
</div>
{% endif %}
