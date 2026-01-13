#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  char s[149];
  int len;
  scanf("%s", s);
  scanf("%d", &len);
  if (strlen(s) >= len) {
	puts("Yes");
  } else {
	  puts("No");
  }
  return 0;
}
